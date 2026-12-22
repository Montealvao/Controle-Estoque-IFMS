<?php

namespace App\Mail;

use App\Models\Venda;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class VendaRealizadaMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Venda $venda)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Confirmação de Venda #' . $this->venda->documento . ' · Estoque IFMS',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.venda-realizada',
        );
    }
}
