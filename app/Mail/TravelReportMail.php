<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\TravelRequest;

class TravelReportMail extends Mailable
{
    use Queueable, SerializesModels;

    public $travelRequest;

    public function __construct(TravelRequest $travelRequest)
    {
        $this->travelRequest = $travelRequest;
    }

    public function build()
    {
        $pdf = \PDF::loadView('tar.pdf', ['travelRequest' => $this->travelRequest]);
        return $this->subject("TAR Report: {$this->travelRequest->tar_id}")
                    ->view('emails.travel_report')
                    ->attachData($pdf->output(), "{$this->travelRequest->tar_id}.pdf", [
                        'mime' => 'application/pdf',
                    ]);
    }
}
