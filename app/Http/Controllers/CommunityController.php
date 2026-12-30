<?php

namespace App\Http\Controllers;

use App\Models\Bookmark;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CommunityController extends Controller
{
    public function index(Request $request): View
    {
        $query = Post::query()
            ->with(['author', 'category', 'tags'])
            ->withCount([
                'comments' => fn ($query) => $query->where('status', 'visible'),
                'reactions',
            ])
            ->published();

        if ($request->filled('q')) {
            $term = trim((string) $request->query('q'));
            $query->where(function ($query) use ($term): void {
                $query->where('title', 'like', '%'.$term.'%')
                    ->orWhere('excerpt', 'like', '%'.$term.'%')
                    ->orWhere('body', 'like', '%'.$term.'%')
                    ->orWhereHas('tags', fn ($tags) => $tags->where('name', 'like', '%'.$term.'%'));
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($category) => $category->where('slug', $request->query('category')));
        }

        if ($request->query('sort') === 'popular') {
            $query->orderByDesc('views_count')->latest();
        } else {
            $query->latest('published_at')->latest();
        }

        $posts = $query->paginate(12)->withQueryString();
        $categories = Category::query()->where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();
        $popularTags = Tag::query()->withCount(['posts' => fn ($query) => $query->published()])->orderByDesc('posts_count')->orderBy('name')->take(8)->get();
        $memberCount = User::query()->count();
        $publishedCount = Post::query()->published()->count();

        return view('community.index', compact('posts', 'categories', 'popularTags', 'memberCount', 'publishedCount'));
    }

    public function directory(Request $request): View
    {
        $members = User::query()->withCount(['followers', 'following', 'posts'])
            ->when($request->filled('q'), fn ($query) => $query->where('name', 'like', '%'.trim((string) $request->query('q')).'%'))
            ->latest('id')->paginate(24)->withQueryString();
        return view('community.member-directory', compact('members'));
    }

    public function profile(User $user): View
    {
        $user->loadCount(['followers', 'following']);
        $posts = $user->posts()->with(['author', 'category', 'tags'])
            ->withCount(['comments' => fn ($query) => $query->where('status', 'visible'), 'reactions'])
            ->published()
            ->latest('published_at')->paginate(10);
        $isFollowing = auth()->check() && auth()->id() !== $user->id ? auth()->user()->following()->whereKey($user->id)->exists() : false;
        $followers = $user->followers()->latest('user_follows.created_at')->take(8)->get();
        $following = $user->following()->latest('user_follows.created_at')->take(8)->get();
        return view('community.profile', compact('user', 'posts', 'isFollowing', 'followers', 'following'));
    }

    public function toggleFollow(Request $request, User $user): RedirectResponse
    {
        abort_if($request->user()->is($user), 422, 'Kendini takip edemezsin.');
        $request->user()->following()->toggle($user->id);
        return back()->with('status', $request->user()->following()->whereKey($user->id)->exists() ? $user->name.' takip edilmeye başlandı.' : $user->name.' takipten çıkarıldı.');
    }

    public function categories(): View
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->withCount(['children'])
            ->withCount(['posts' => fn ($query) => $query->published()])
            ->orderBy('sort_order')->orderBy('name')->paginate(24);
        return view('community.categories', compact('categories'));
    }

    public function category(Category $category): View
    {
        abort_unless($category->is_active, 404);
        $posts = Post::query()->with(['author', 'category', 'tags'])
            ->withCount(['comments' => fn ($query) => $query->where('status', 'visible'), 'reactions'])
            ->published()->where('category_id', $category->id)
            ->latest('published_at')->paginate(12);
        return view('community.category', compact('category', 'posts'));
    }

    public function tags(): View
    {
        $tags = Tag::query()
            ->withCount(['posts' => fn ($query) => $query->published()])
            ->whereHas('posts', fn ($query) => $query->published())
            ->orderByDesc('posts_count')->orderBy('name')->paginate(48);
        return view('community.tags', compact('tags'));
    }

    public function tag(Tag $tag): View
    {
        $posts = $tag->posts()->with(['author', 'category', 'tags'])
            ->withCount(['comments' => fn ($query) => $query->where('status', 'visible'), 'reactions'])
            ->published()
            ->latest('published_at')->paginate(12);
        return view('community.tag', compact('tag', 'posts'));
    }

    public function show(Post $post): View
    {
        abort_unless($post->isPublished() || $post->canBeManagedBy(auth()->user()), 404);

        $post->increment('views_count');
        $post->load(['author', 'category', 'tags']);
        $comments = $post->comments()->where('status', 'visible')->with('author')->latest()->get();

        return view('community.show', compact('post', 'comments'));
    }

    public function create(): View
    {
        return view('community.create', ['categories' => Category::where('is_active', true)->orderBy('sort_order')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePost($request);

        $baseSlug = Str::substr(Str::slug($data['title']), 0, 200) ?: 'gonderi';
        $slug = $baseSlug;
        $suffix = 2;
        // "create" adresi yeni gönderi formuna ait.
        while ($slug === 'create' || Post::where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$suffix++;
        }

        $post = Post::create([
            'user_id' => $request->user()->id,
            'category_id' => $data['category_id'] ?? null,
            'title' => $data['title'],
            'slug' => $slug,
            'excerpt' => $data['excerpt'] ?? null,
            'body' => $data['body'],
            'status' => 'published',
            'published_at' => now(),
        ]);

        $this->syncTags($post, $data['tags'] ?? '');

        return redirect()->route('posts.show', $post)->with('status', 'Gönderin yayımlandı.');
    }

    public function edit(Request $request, Post $post): View
    {
        abort_unless($post->canBeManagedBy($request->user()), 403);

        return view('community.edit', [
            'post' => $post->load('tags'),
            'categories' => Category::where('is_active', true)->orWhere('id', $post->category_id)->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        abort_unless($post->canBeManagedBy($request->user()), 403);
        $data = $this->validatePost($request, $post);

        $changes = [
            'title' => $data['title'],
            'excerpt' => $data['excerpt'] ?? null,
            'category_id' => $data['category_id'] ?? null,
        ];
        if (! $post->isHtml()) {
            $changes['body'] = $data['body'];
        }

        $post->update($changes);
        $this->syncTags($post, $data['tags'] ?? '');

        return redirect()->route('posts.show', $post)->with('status', 'Gönderi güncellendi.');
    }

    public function destroy(Request $request, Post $post): RedirectResponse
    {
        abort_unless($post->canBeManagedBy($request->user()), 403);
        $post->delete();

        return redirect()->route('home')->with('status', 'Gönderi silindi.');
    }

    /** @return array<string, mixed> */
    private function validatePost(Request $request, ?Post $post = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            // Panelde biçimlendirilen içerik düz metin formundan değiştirilmez.
            'body' => $post?->isHtml() ? ['exclude'] : ['required', 'string', 'min:20', 'max:50000'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'tags' => ['nullable', 'string', 'max:700', function (string $attribute, mixed $value, \Closure $fail): void {
                foreach (explode(',', (string) $value) as $name) {
                    if (mb_strlen(trim($name)) > 80) {
                        $fail('Her etiket en fazla 80 karakter olabilir.');

                        return;
                    }
                }
            }],
        ]);
    }

    private function syncTags(Post $post, string $input): void
    {
        $ids = collect(explode(',', $input))
            ->map(fn (string $name): string => trim($name))
            ->filter()
            ->unique(fn (string $name): string => mb_strtolower($name))
            ->take(8)
            ->map(fn (string $name): ?int => Tag::findOrCreateByName($name)?->id)
            ->filter()
            ->unique();

        $post->tags()->sync($ids->all());
    }

    public function bookmarks(): View
    {
        $bookmarks = auth()->user()->bookmarks()->whereHas('post', fn ($query) => $query->published())->with('post.author')->latest()->paginate(20);
        return view('community.bookmarks', compact('bookmarks'));
    }

    public function pendingComments(): View
    {
        abort_unless(auth()->user()->hasRole('admin', 'editor'), 403);
        $comments = Comment::where('status', 'pending')->with(['author', 'post'])->latest()->paginate(30);
        return view('community.pending-comments', compact('comments'));
    }

    public function moderateComment(Request $request, Comment $comment): RedirectResponse
    {
        abort_unless($request->user()->hasRole('admin', 'editor'), 403);
        $data = $request->validate(['status' => ['required', 'in:visible,rejected']]);
        $comment->update(['status' => $data['status']]);

        return back()->with('status', 'Yorum moderasyonu güncellendi.');
    }

    public function members(): View
    {
        abort_unless(auth()->user()->hasRole('admin'), 403);
        return view('community.members', ['members' => User::query()->latest()->paginate(30)]);
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        abort_unless($request->user()->hasRole('admin'), 403);
        abort_if($request->user()->is($user), 422, 'Kendi yönetici rolünü bu ekrandan değiştiremezsin.');

        $data = $request->validate(['role' => ['required', 'in:member,author,editor,admin']]);
        $user->update(['role' => $data['role']]);

        return back()->with('status', 'Üye rolü güncellendi.');
    }
}
