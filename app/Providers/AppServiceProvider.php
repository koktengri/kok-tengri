<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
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
