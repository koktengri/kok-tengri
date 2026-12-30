<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::defaultView('partials.pagination');

        // Her sayfanın sol menüsü ve sağ sütunu.
        View::composer('layouts.app', function ($view): void {
            $view->with([
                'menuCategories' => Category::query()->where('is_active', true)->orderBy('sort_order')->orderBy('name')->take(12)->get(),
                'popularPosts' => Post::query()->published()->orderByDesc('views_count')->latest('id')->take(4)->get(['id', 'title', 'slug', 'views_count']),
                'popularTags' => Tag::query()
                    ->withCount(['posts' => fn ($query) => $query->published()])
                    ->whereHas('posts', fn ($query) => $query->published())
                    ->orderByDesc('posts_count')->orderBy('name')->take(10)->get(),
            ]);
        });

        // Bağlantı istekteki Host başlığından değil, APP_URL'den üretilir.
        ResetPassword::createUrlUsing(fn (object $user, string $token): string => rtrim((string) config('app.url'), '/')
            .route('password.reset', ['token' => $token, 'email' => $user->getEmailForPasswordReset()], false));

        ResetPassword::toMailUsing(fn (object $user, string $token): MailMessage => (new MailMessage)
            ->subject('Şifre sıfırlama · Kök Tengri')
            ->greeting('Merhaba!')
            ->line('Hesabın için şifre sıfırlama isteği aldık.')
            ->action('Şifremi sıfırla', call_user_func(ResetPassword::$createUrlCallback, $user, $token))
            ->line('Bu bağlantı '.config('auth.passwords.users.expire').' dakika geçerlidir.')
            ->line('Bu isteği sen yapmadıysan bir şey yapmana gerek yok.')
            ->salutation('Kök Tengri'));
    }
}
