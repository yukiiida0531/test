<?php

namespace App\Mail\Project;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Approval;
use App\User;

class ApprovalCommented extends Mailable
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
      $format = '【稟議書番号：%s】【%s】稟議書（%s）%sコメントが記入されました';
      return $this->subject(sprintf($format
            , $this->approval->approval_code
            , $this->approval->approvalState->currentUser->nickname
            , config('common.application_type')[$this->approval->application_type]['name']
            , config('common.flow_status')[$this->approval->approvalState->current_status]))
        ->view('emails.project.approval.commented')
        ->with(['approval' => $this->approval]);
    }
}
