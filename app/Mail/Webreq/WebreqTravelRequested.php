<?php

namespace App\Mail\Webreq;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\TravelWebreq;

class WebreqTravelRequested extends Mailable
{
    use Queueable, SerializesModels;

    private $webreq;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(TravelWebreq $webreq)
    {
      $this->webreq = $webreq;
    }


    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
      $format = '【旅費・仮払申請：%s】  %s (%s) %s';
      return $this->subject(sprintf($format, $this->webreq->code, $this->webreq->requested_date, $this->webreq->user->employee_code, $this->webreq->user->name))
        ->view('emails.webreq.travel.requested')
        ->with(['webreq' => $this->webreq]);
    }
}
