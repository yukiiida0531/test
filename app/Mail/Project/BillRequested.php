<?php

namespace App\Mail\Project;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\ProjectDetail;
use App\User;

class BillRequested extends Mailable
{
    use Queueable, SerializesModels;

    private $projectDetail;
    private $user;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(ProjectDetail $projectDetail, User $user)
    {
      $this->projectDetail = $projectDetail;
      $this->user = $user;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
      $format = '【請求項番：%s】【%s】請求依頼';
      return $this->subject(sprintf($format, $this->projectDetail->billing_number, $this->user->nickname))
        ->view('emails.project.billable')
        ->with(['projectDetail' => $this->projectDetail]);
    }
}
