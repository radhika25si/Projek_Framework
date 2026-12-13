<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WelcomePelanggan extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Selamat Datang di Berkah Kue, ' . $notifiable->nama . '!')
            ->greeting('Halo, ' . $notifiable->nama . '!')
            ->line('Data pelanggan Anda berhasil didaftarkan pada Sistem Berkah Kue.')
            ->line('Berikut informasi pelanggan Anda:')
            ->line('Nama: ' . $notifiable->nama)
            ->line('Email: ' . $notifiable->email)
            ->line('No. Telepon: ' . $notifiable->nomor_telepon)
            ->action('Kunjungi Berkah Kue', route('beranda'))
            ->line('Terima kasih telah bergabung bersama Berkah Kue.')
            ->salutation('Salam, Tim Berkah Kue');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'nama' => $notifiable->nama,
            'email' => $notifiable->email,
            'message' => 'Data pelanggan berhasil didaftarkan pada Sistem Berkah Kue.',
        ];
    }
}
