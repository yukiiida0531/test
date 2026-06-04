<?php

namespace App\Mail\Webreq;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\HolidayWebreq;

class WebreqHolidayRequested extends Mailable
{
    use Queueable, SerializesModels;

    private $webreq;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(HolidayWebreq $webreq)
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
      $format = '【休暇申請：%s】  %s (%s) %s';
      return $this->subject(sprintf($format, $this->webreq->code, $this->webreq->requested_date, $this->webreq->user->employee_code, $this->webreq->user->name))
        ->view('emails.webreq.holiday.requested')
        ->with(['webreq' => $this->webreq]);
    }
}
