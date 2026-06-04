<?php

namespace App\Mail\Webreq;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\HolidayWebreq;

class WebreqHolidayDeleted extends Mailable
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
      $format = '【休暇申請 取消：%s】  %s (%s) %s';
      $user = $this->webreq->user;
      return $this->subject(sprintf($format, $this->webreq->code, $this->webreq->requested_date, $user->employee_code, $user->name))
        ->view('emails.webreq.holiday.deleted')
        ->with(['webreq' => $this->webreq]);
    }
}
