<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\DatabaseMessage;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class HospitalCreated extends Notification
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
        return ['database' ,'mail' ];
    }

    /**
     * Get the mail representation of the notification.
     */

        public function toMail(object $notifiable): MailMessage
        {
            return (new MailMessage)
                ->greeting('مرحبًا ' . $notifiable->name)
                ->line('إضافة مستشفى جديد')
                ->line('تمت إضافة مستشفى جديد إلى نظام Right Guide.')
                ->action('عرض المستشفيات', route('dashboard.hospital.index'))
                ->line('شكرًا لاستخدامك النظام.');
        }


    public function toDatabase($notifiable) :DatabaseMessage
    {
        // dd($notifiable);
        return new DatabaseMessage([
            'title' => 'مستشفى جديد',
            'message' => 'تمت إضافة مستشفى جديد إلى النظام',
            'url' => route('dashboard.hospital.index'),
        ]);
    }






    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
