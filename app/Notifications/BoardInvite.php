<?php

namespace App\Mail;

use App\Models\Board;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BoardInvite extends Mailable
{
    use Queueable, SerializesModels;

    public $board;
    public $inviter;

    public function __construct(Board $board, User $inviter)
    {
        $this->board = $board;
        $this->inviter = $inviter;
    }

    public function build()
    {
        return $this->subject('You are invited to a Board')
                    ->view('emails.board_invite'); // nanti buat file blade di resources/views/emails/board_invite.blade.php
    }
}
