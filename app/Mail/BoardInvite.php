<?php

namespace App\Mail;

use App\Models\Board;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BoardInvite extends Mailable
{
    use Queueable, SerializesModels;

    public Board $board;
    public User $inviter;

    /**
     * Buat instance baru dari email undangan.
     */
    public function __construct(Board $board, User $inviter)
    {
        $this->board = $board;
        $this->inviter = $inviter;
    }

    /**
     * Tentukan subjek email.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '📋 Undangan Bergabung ke Board - ' . $this->board->title,
        );
    }

    /**
     * Tentukan view yang digunakan untuk isi email.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.board_invite', // menggunakan Blade biasa, bukan markdown
        );
    }

    /**
     * Tidak ada lampiran.
     */
    public function attachments(): array
    {
        return [];
    }
}
