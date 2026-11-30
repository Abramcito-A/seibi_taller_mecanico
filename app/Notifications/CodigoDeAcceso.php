<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Código de verificación en dos pasos del inicio de sesión. Se envía de forma síncrona: el usuario lo espera en pantalla.
 */
class CodigoDeAcceso extends Notification
{
    public function __construct(public string $code, public int $minutes) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(User $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Tu código de acceso: '.$this->code.' · '.config('seibi.workshop_name'))
            ->greeting('Hola, '.$notifiable->name)
            ->line('Usa este código para terminar de iniciar sesión en '.config('seibi.workshop_name').':')
            ->line('**'.$this->code.'**')
            ->line("Vence en {$this->minutes} minutos y solo sirve una vez.")
            ->line('Si no intentaste entrar, alguien conoce tu contraseña: cámbiala desde «¿Olvidaste tu contraseña?» y avisa al administrador.')
            ->salutation('Equipo '.config('seibi.workshop_name'));
    }
}
