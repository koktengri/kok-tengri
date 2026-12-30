<?php

namespace Tests\Feature;

use App\Filament\Resources\PostResource\Pages\CreatePost;
use App\Filament\Resources\PostResource\Pages\EditPost;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Tests\TestCase;

class CommunityTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role = 'member'): User
    {
        return User::factory()->create(['role' => $role]);
    }

    private function makePost(array $attributes = []): Post
    {
        static $number = 0;
        $number++;

        return Post::create([
            'user_id' => $attributes['user_id'] ?? $this->user()->id,
            'title' => "Deneme {$number}",
            'slug' => "deneme-{$number}",
            'body' => 'Yeterince uzun bir deneme metni.',
            'status' => 'published',
            'published_at' => now()->subMinute(),
            ...$attributes,
        ])->refresh();
    }

    public function test_public_pages_open(): void
    {
        $post = $this->makePost();
        $post->tags()->attach(Tag::findOrCreateByName('Tarih'));

        foreach (['/', '/members', "/members/{$post->user_id}", '/categories', '/tags', '/tags/tarih', "/posts/{$post->slug}", '/login', '/register', '/forgot-password', '/hakkinda', '/kurallar', '/gizlilik'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_only_editors_and_admins_enter_the_panel(): void
    {
        foreach (['local', 'production'] as $environment) {
            config(['app.env' => $environment]);
            $this->actingAs($this->user())->get('/cp')->assertForbidden();
            $this->actingAs($this->user('author'))->get('/cp')->assertForbidden();
            $this->actingAs($this->user('editor'))->get('/cp')->assertOk();
            $this->actingAs($this->user('admin'))->get('/cp')->assertOk();
        }
    }

    public function test_unpublished_posts_are_closed(): void
    {
        foreach ([['status' => 'draft'], ['status' => 'hidden'], ['published_at' => now()->addDay()]] as $state) {
            $post = $this->makePost($state);

            $this->actingAs($this->user());
            $this->get("/posts/{$post->slug}")->assertNotFound();
            $this->post("/posts/{$post->id}/comments", ['body' => 'Merhaba'])->assertNotFound();
            $this->post("/posts/{$post->id}/reaction", ['reaction' => 'like'])->assertNotFound();
            $this->post("/posts/{$post->id}/bookmark")->assertNotFound();
            $this->actingAs($post->author)->get("/posts/{$post->slug}")->assertOk();
        }
    }

    public function test_html_is_rendered_safely_and_plain_text_stays_escaped(): void
    {
        $html = $this->makePost(['body_format' => 'html', 'body' => '<p>Merhaba <strong>dünya</strong></p><script>alert(1)</script>']);
        $this->get("/posts/{$html->slug}")->assertSee('<strong>dünya</strong>', false)->assertDontSee('alert(1)', false);

        $text = $this->makePost(['body' => '<b>düz metin</b> olarak kalmalı']);
        $this->get("/posts/{$text->slug}")->assertSee('&lt;b&gt;düz metin&lt;/b&gt;', false);
    }

    public function test_panel_marks_html_and_keeps_line_breaks(): void
    {
        $this->actingAs($admin = $this->user('admin'));

        Livewire::test(CreatePost::class)
            ->fillForm(['user_id' => $admin->id, 'title' => 'Panel', 'slug' => 'panel', 'body' => '<p>Panel yazısı</p>', 'status' => 'published'])
            ->call('create')->assertHasNoFormErrors();
        $this->assertTrue(Post::firstWhere('slug', 'panel')->isHtml());

        $post = $this->makePost(['body' => "Birinci\nikinci\n\nüçüncü <etiket>"]);
        Livewire::test(EditPost::class, ['record' => $post->getRouteKey()])->call('save')->assertHasNoFormErrors();
        $this->assertSame('<p>Birinci<br>ikinci</p><p>üçüncü &lt;etiket&gt;</p>', $post->refresh()->body);
        $this->assertTrue($post->isHtml());
    }

    public function test_symbol_and_long_tags_do_not_break(): void
    {
        $this->actingAs($this->user());
        $data = ['title' => 'Create', 'body' => 'Yeterince uzun bir deneme metni.'];

        $this->post('/posts', [...$data, 'tags' => '🔥, Tarih, tarih'])->assertRedirect('/posts/create-2');
        $this->assertSame(['tarih'], Tag::pluck('slug')->all());
        $this->get('/tags')->assertOk();
        $this->post('/posts', [...$data, 'tags' => str_repeat('a', 81)])->assertSessionHasErrors('tags');
    }

    public function test_owner_can_edit_and_delete_but_others_cannot(): void
    {
        $post = $this->makePost();
        $data = ['title' => 'Yeni başlık', 'body' => 'Güncellenmiş ve yeterince uzun metin.', 'tags' => 'Kültür'];

        $this->put("/posts/{$post->id}", $data)->assertRedirect('/login');
        $this->actingAs($this->user());
        $this->get("/posts/{$post->slug}/edit")->assertForbidden();
        $this->put("/posts/{$post->id}", $data)->assertForbidden();
        $this->delete("/posts/{$post->id}")->assertForbidden();

        $this->actingAs($post->author);
        $this->get("/posts/{$post->slug}")->assertSee('Düzenle');
        $this->get("/posts/{$post->slug}/edit")->assertOk()->assertSee($post->body);
        $this->put("/posts/{$post->id}", $data)->assertRedirect("/posts/{$post->slug}");
        $this->assertSame('Yeni başlık', $post->refresh()->title);
        $this->assertSame(['Kültür'], $post->tags->pluck('name')->all());
        $this->delete("/posts/{$post->id}")->assertRedirect('/');
        $this->assertModelMissing($post);
    }

    public function test_editing_a_panel_post_keeps_its_body(): void
    {
        $post = $this->makePost(['body_format' => 'html', 'body' => '<p>Biçimli içerik</p>']);

        $this->actingAs($post->author)->get("/posts/{$post->slug}/edit")->assertOk()->assertDontSee('name="body"', false);
        $this->put("/posts/{$post->id}", ['title' => 'Yeni', 'body' => 'Üzerine yazılmaması gereken metin'])->assertRedirect();
        $this->assertSame('<p>Biçimli içerik</p>', $post->refresh()->body);
    }

    public function test_feed_shows_the_viewers_own_state(): void
    {
        $post = $this->makePost();
        $this->actingAs($viewer = $this->user());
        $this->post("/posts/{$post->id}/reaction", ['reaction' => 'love']);
        $this->post("/posts/{$post->id}/bookmark");
        $this->post("/members/{$post->user_id}/follow");

        $seen = Post::query()->forFeed($viewer)->first();
        $this->assertSame('love', $seen->my_reaction);
        $this->assertTrue((bool) $seen->is_bookmarked);
        $this->assertTrue((bool) $seen->author->is_followed);

        $other = Post::query()->forFeed($this->user())->first();
        $this->assertNull($other->my_reaction);
        $this->assertFalse((bool) $other->is_bookmarked || (bool) $other->author->is_followed);

        foreach (['/', '/bookmarks', "/members/{$post->user_id}?tab=followers", "/members/{$viewer->id}?tab=following"] as $url) {
            $this->get($url)->assertOk()->assertSee('Takiptesin');
        }
        $this->get('/olmayan-sayfa')->assertNotFound()->assertSee('Sayfa bulunamadı');
    }

    public function test_staff_pages_open(): void
    {
        $post = $this->makePost();
        $post->comments()->create(['user_id' => $post->user_id, 'body' => 'Bekleyen yorum', 'status' => 'pending']);
        $this->actingAs($this->user('admin'));

        $this->get('/admin/community/comments/pending')->assertOk()->assertSee('Bekleyen yorum');
        $this->get('/admin/community/members')->assertOk()->assertSee($post->author->email);
        $this->get('/posts/create')->assertOk();
    }

    public function test_password_reset(): void
    {
        Notification::fake();
        config(['app.url' => 'https://koktengri.org']);
        $user = $this->user();

        $known = $this->post('/forgot-password', ['email' => $user->email])->assertSessionHasNoErrors();
        $unknown = $this->post('/forgot-password', ['email' => 'yok@example.com'])->assertSessionHasNoErrors();
        $this->assertSame($known->getSession()->get('status'), $unknown->getSession()->get('status'));

        $token = null;
        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $mail) use ($user, &$token): bool {
            $token = $mail->token;

            return str_starts_with($mail->toMail($user)->actionUrl, 'https://koktengri.org/reset-password/');
        });

        $data = ['email' => $user->email, 'password' => 'yepyeni-sifre', 'password_confirmation' => 'yepyeni-sifre'];
        $this->get("/reset-password/{$token}?email={$user->email}")->assertOk()->assertSee($user->email);
        $this->post('/reset-password', [...$data, 'token' => 'yanlis'])->assertSessionHasErrors('email');
        $this->post('/reset-password', [...$data, 'token' => $token])->assertRedirect('/login');
        $this->post('/login', ['email' => $user->email, 'password' => 'yepyeni-sifre'])->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
    }
}
