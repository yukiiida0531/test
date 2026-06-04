<?php

namespace App\Mail\Project;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Project;
use App\ProjectDetail;
use App\User;

class ProjectUpdated extends Mailable
{
    use Queueable, SerializesModels;

    private $projectDetail;
    private $before;
    private $beforeProject;
    private $user;
    private $domains;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(ProjectDetail $projectDetail, ProjectDetail $before, Project $beforeProject, User $user, $domains)
    {
      $this->projectDetail = $projectDetail;
      $this->before = $before;
      $this->beforeProject = $beforeProject;
      $this->user = $user;
      $this->domains = $domains;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
      $format = '【作業項番：%s】【%s】プロジェクト情報 更新';
      return $this->subject(sprintf($format, $this->projectDetail->full_id, $this->user->nickname))
        ->view('emails.project.updated')
        ->with(['current' => $this->projectDetail, 'before' => $this->before, 'beforeProject' => $this->beforeProject, 'domains' => $this->domains]);
    }
}
