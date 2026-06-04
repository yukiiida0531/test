<?php

namespace App\Mail\Project;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\ProjectDetail;
use App\User;

class ProjectCreated extends Mailable
{
    use Queueable, SerializesModels;

    private $projectDetail;
    private $user;
    private $domains;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(ProjectDetail $projectDetail, User $user, $domains)
    {
      $this->projectDetail = $projectDetail;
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
      $format = '【作業項番：%s】【%s】プロジェクト情報 新規登録';
      return $this->subject(sprintf($format, $this->projectDetail->full_id, $this->user->nickname))
        ->view('emails.project.created')
        ->with(['projectDetail' => $this->projectDetail, 'domains' => $this->domains]);
    }
}
