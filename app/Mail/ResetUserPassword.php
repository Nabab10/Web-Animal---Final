<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ResetUserPassword extends Mailable
{
    use Queueable, SerializesModels;

    public User $user;
    public string $password;

    public function __construct(User $user, string $password)
    {
        $this->user     = $user;
        $this->password = $password;
    }

    public function build(): static
    {
        return $this->subject('Réinitialisation de votre mot de passe')
                    ->view('emails.reset_user_password');
    }
}
