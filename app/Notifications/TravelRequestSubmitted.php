<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\TravelRequest;
use Illuminate\Notifications\Messages\MailMessage;

class TravelRequestSubmitted extends Notification
{
    use Queueable;

    protected $travelRequest;

    public function __construct(TravelRequest $travelRequest)
    {
        $this->travelRequest = $travelRequest;
    }

    public function via($notifiable) {
        return ['mail','database'];
    }

    public function toMail($notifiable) {
        return (new MailMessage)
            ->subject("TAR Submitted: {$this->travelRequest->tar_id}")
            ->line("A travel request has been submitted and requires your approval.")
            ->action('Review TAR', url(route('travel-requests.show', $this->travelRequest->id)))
            ->line('Thank you.');
    }

    public function toArray($notifiable) {
        return [
            'tar_id' => $this->travelRequest->tar_id,
            'travel_request_id' => $this->travelRequest->id,
            'message' => 'Travel request submitted'
        ];
    }
}
