<?php

namespace App\Models;

use Filament\Forms\Components\RichEditor\RichContentRenderer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Post extends Model
{
    protected $fillable = ['user_id', 'category_id', 'title', 'slug', 'excerpt', 'body', 'body_format', 'status', 'published_at'];

    protected function casts(): array
    {
        return ['published_at' => 'datetime'];
    }

    /** Herkese açık gönderiler: yayımlanmış ve yayın tarihi gelmiş. */
    public function scopePublished(Builder $query): void
    {
        $query->where('status', 'published')
            ->where(fn (Builder $query) => $query->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    public function isPublished(): bool
    {
        return $this->status === 'published' && ($this->published_at === null || $this->published_at->lte(now()));
    }

    public function canBeManagedBy(?User $user): bool
    {
        return $user !== null && ($user->id === $this->user_id || $user->hasRole('admin', 'editor'));
    }

    /** Panelden yazılan gönderiler HTML, siteden yazılanlar düz metindir. */
    public function isHtml(): bool
    {
        return $this->body_format === 'html';
    }

    /** Zararlı etiketlerden arındırılmış içerik (yalnızca HTML gönderiler için). */
    public function renderedBody(): string
    {
        return RichContentRenderer::make($this->body)->toHtml();
    }

    public function plainBody(): string
    {
        if (! $this->isHtml()) {
            return $this->body;
        }

        $text = preg_replace('/<(br|\/p|\/h[1-6]|\/li|\/blockquote)\b[^>]*>/i', ' ', $this->body);

        return trim(html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5));
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function reactions(): HasMany
    {
        return $this->hasMany(PostReaction::class);
    }

    public function bookmarks(): HasMany
    {
        return $this->hasMany(Bookmark::class);
    }
}
