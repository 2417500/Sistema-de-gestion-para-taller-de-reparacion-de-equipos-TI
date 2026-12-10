<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (config('mail.default') === 'smtp') {
            $transport = Mail::mailer('smtp')->getSymfonyTransport();
            if (method_exists($transport, 'getStream')) {
                $stream = $transport->getStream();
                if (method_exists($stream, 'setStreamOptions')) {
                    $stream->setStreamOptions([
                        'ssl' => [
                            'allow_self_signed' => true,
                            'verify_peer'       => false,
                            'verify_peer_name'  => false,
                        ],
                    ]);
                }
            }
        }

        VerifyEmail::toMailUsing(function (object $notifiable, string $url) {
            return (new MailMessage)
                ->subject('Verifica tu correo electrónico - TecnoFix SoporTec')
                ->greeting('¡Hola, ' . ($notifiable->name ?? 'Cliente') . '!')
                ->line('Por favor haz clic en el botón de abajo para verificar tu dirección de correo electrónico y activar tu acceso al Portal del Cliente.')
                ->action('Verificar Correo Electrónico', $url)
                ->line('Si no creaste una cuenta en SoporTec, no es necesario realizar ninguna acción.');
        });
    }
}