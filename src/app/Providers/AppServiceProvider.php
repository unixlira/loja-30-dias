<?php

namespace App\Providers;

use App\Services\Cart;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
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
        // O e-mail de "redefinir senha" do Laravel, em português
        ResetPassword::toMailUsing(function ($user, string $token) {
            $url = route('password.reset', ['token' => $token, 'email' => $user->email]);

            return (new MailMessage)
                ->subject('Crie uma nova senha · FerraKora')
                ->greeting('Olá, ' . $user->name . '!')
                ->line('Recebemos um pedido para criar uma nova senha na sua conta.')
                ->action('Criar nova senha', $url)
                ->line('O link vale por 60 minutos. Se não foi você, ignore este e-mail: sua senha continua a mesma.')
                ->salutation('Equipe FerraKora');
        });

        // Toda vez que o header for desenhado, ele recebe o número de itens do carrinho
        View::composer('partials.header', function ($view) {
            $view->with('cartCount', app(Cart::class)->count());
        });
    }
}
