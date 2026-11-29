<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Enlace para restablecer la contraseña del personal. Se envía de forma síncrona: el usuario lo espera en ese momento.
 */
class RestablecerContrasena extends Notification
{
    public function __construct(public string $token) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(User $notifiable): MailMessage
    {
        $minutes = (int) config('auth.passwords.'.config('auth.defaults.passwords').'.expire');
        $url = rtrim((string) config('app.url'), '/').route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false);

        return (new MailMessage)
            ->subject('Restablece tu contraseña · '.config('seibi.workshop_name'))
            ->greeting('Hola, '.$notifiable->name)
            ->line('Recibimos una solicitud para restablecer la contraseña de tu cuenta en '.config('seibi.workshop_name').'.')
            ->action('Crear una contraseña nueva', $url)
            ->line("Este enlace vence en {$minutes} minutos y solo se puede usar una vez.")
            ->line('Si no solicitaste el cambio, ignora este correo: tu contraseña actual sigue siendo válida.')
            ->salutation('Equipo '.config('seibi.workshop_name'));
    }
}
