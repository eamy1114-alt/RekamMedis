<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class VerifyNewEmailCode extends Notification
{
    use Queueable;

    public function __construct(
        public readonly string $code,
        public readonly int $expiresInMinutes = 10,
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Kode verifikasi perubahan email')
            ->greeting('Halo,')
            ->line('Gunakan kode berikut untuk menyelesaikan perubahan email akun Anda:')
            ->line($this->code)
            ->line("Kode berlaku selama {$this->expiresInMinutes} menit.")
            ->line('Jika Anda tidak meminta perubahan ini, abaikan email ini.');
    }
}
