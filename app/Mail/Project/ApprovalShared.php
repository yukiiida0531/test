<?php

namespace App\Mail\Project;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Approval;
use App\User;

class ApprovalShared extends Mailable
{
    use Queueable, SerializesModels;

    private $approval;
    private $user;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Approval $approval, User $user)
    {
      $this->approval = $approval;
      $this->user = $user;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
      $commented = isset($this->approval->lastFlowDetail->flow_comment) ? '（コメントあり）' : '';  
      $format = '【稟議書番号：%s】稟議書（%s）共有が完了しました'.$commented;
      return $this->subject(sprintf($format, $this->approval->approval_code, config('common.application_type')[$this->approval->application_type]['name']))
        ->view('emails.project.approval.shared')
        ->with(['approval' => $this->approval]);
    }
}
