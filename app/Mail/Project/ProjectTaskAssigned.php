<?php

namespace App\Mail\Project;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\ProjectTask;
use App\User;

class ProjectTaskAssigned extends Mailable
{
    use Queueable, SerializesModels;

    private $projectTask;
    private $user;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(ProjectTask $projectTask, User $user)
    {
      $this->projectTask = $projectTask;
      $this->user = $user;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
      $format = '【作業項番：%s】【%s】タスク割当(%s)';
      return $this->subject(sprintf($format, $this->projectTask->projectDetail->full_id, $this->user->nickname, $this->projectTask->user->nickname))
        ->view('emails.project.task.assigned')
        ->with(['projectTask' => $this->projectTask]);
    }
}
