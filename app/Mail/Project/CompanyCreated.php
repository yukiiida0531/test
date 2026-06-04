<?php

namespace App\Mail\Project;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Company;
use App\User;

class CompanyCreated extends Mailable
{
    use Queueable, SerializesModels;

    private $company;
    private $user;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Company $company, User $user)
    {
      $this->company = $company;
      $this->user = $user;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
      $format = '【取引先コード：%05d】【%s】取引先情報 新規登録';
      return $this->subject(sprintf($format, $this->company->id, $this->user->nickname))
        ->view('emails.company.created')
        ->with(['company' => $this->company]);
    }
}
