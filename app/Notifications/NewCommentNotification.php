<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class NewCommentNotification extends Notification
{
    use Queueable;

    protected $comment;
    protected $type;

    public function __construct($comment, $type = 'new')
    {
        $this->comment = $comment;
        $this->type = $type;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->greeting('Hello ' . $notifiable->name)
            ->line($this->type === 'reply' ? 
                   'Someone replied to your comment.' : 
                   'A new comment was posted on your article.')
            ->action('View Comment', url('/posts/' . $this->comment->post_id))
            ->line('Thank you for using our application!');
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => $this->type === 'reply' ?
                         'Someone replied to your comment.' :
                         'A new comment was posted on your article.',
            'comment_id' => $this->comment->id,
            'post_id' => $this->comment->post_id,
        ];
    }
}
