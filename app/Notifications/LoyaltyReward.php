<?php

namespace App\Notifications;


use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class LoyaltyReward extends Notification
{
    use Queueable;

    public $user;

    /**
     * Create a new notification instance.
     *
     * @param $user
     * @return void
     */
    public function __construct($user)
    {
        $this->user = $user;
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Congratulations! You have earned a reward!')
            ->greeting('Hello ' . $this->user->name . ',')
            ->line('You currently have ' . $this->user->points . ' loyalty points ! .') 
            ->line('Use your points to receive special discounts and rewards.')
            ->action('View my points', url('/user/' . $this->user->id . '/points'))
            ->line('Thank you for your loyalty!');
    }
    
    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail']; // This sends the email via the 'mail' channel.
    }
}
