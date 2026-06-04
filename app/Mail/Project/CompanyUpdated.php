<?php

namespace App\Mail\Project;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Company;
use App\User;

class CompanyUpdated extends Mailable
{
    use Queueable, SerializesModels;

    private $company;
    private $before;
    private $user;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Company $company, Company $before, User $user)
    {
      $this->company = $company;
      $this->before = $before;
      $this->user = $user;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
      $format = '【取引先コード：%05d】【%s】取引先情報 更新';
      return $this->subject(sprintf($format, $this->company->id, $this->user->nickname))
        ->view('emails.company.updated')
        ->with(['company' => $this->company, 'before' => $this->before]);
    }
}
