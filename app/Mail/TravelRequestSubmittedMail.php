<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TravelRequestSubmittedMail extends Mailable
{
    use Queueable, SerializesModels;
    public $tar;
    public function __construct($tar){ $this->tar = $tar; }
    public function build(){
        return $this->subject('TAR Submitted: '.$this->tar->tar_id)
                    ->view('emails.approval_notification')
                    ->with('tar',$this->tar);
    }
}
