<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Pagerlite\Laravel\Models\Incident;

final class IncidentTriggered extends Notification
{
    public function __construct(public Incident $incident) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->error()
            ->subject(sprintf('[PagerLite] %s', $this->incident->title))
            ->line(sprintf('A new incident needs your attention: %s', $this->incident->title));

        if ($this->incident->service !== null) {
            $mail->line(sprintf('Service: %s', $this->incident->service));
        }

        if ($this->incident->message !== null) {
            $mail->line($this->incident->message);
        }

        return $mail->action('Open PagerLite', route('pagerlite.dashboard'));
    }
}
