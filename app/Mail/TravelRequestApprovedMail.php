<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TravelRequestApprovedMail extends Mailable
{
    use Queueable, SerializesModels;
    public $tar;
    public function __construct($tar){ $this->tar = $tar; }
    public function build(){
        return $this->subject('TAR Approved: '.$this->tar->tar_id)
                    ->view('emails.travel_report')
                    ->with('tar',$this->tar);
    }
}
