<?php
namespace App\Notifications\Channels;
use Illuminate\Notifications\Notification;
class WhatsAppChannel
{
    public function send(object $notifiable, Notification $notification): void
    {
        // Siap dihubungkan dengan WhatsApp gateway melalui konfigurasi WHATSAPP_* pada .env.
    }
}
