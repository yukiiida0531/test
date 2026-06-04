<?php

namespace App\Mail\Project;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Approval;
use App\User;

class ApprovalServerUpdate extends Mailable
{
    use Queueable, SerializesModels;

    private $approval;
    private $user;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Approval $approval,$numberOfDays)
    {
      $this->approval = $approval;
      $this->numberOfDays = $numberOfDays;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
      $format = '【更新%s日前】レンタルサーバー関連の更新お知らせメール';
      return $this->subject(sprintf($format, $this->numberOfDays))
        ->view('emails.project.approval.serverupdate')
        ->with(['approval' => $this->approval,'numberOfDays' => $this->numberOfDays]);
    }
}
