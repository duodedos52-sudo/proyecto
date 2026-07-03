<?php

namespace App\Mail;

use App\Models\Venta;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TicketVentaMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Venta $venta)
    {
        $this->venta->loadMissing('detalles');
    }

    public function build()
    {
        return $this->subject("Tu ticket de compra {$this->venta->folio} · POS Extra")
            ->view('correos.ticket-venta');
    }
}
