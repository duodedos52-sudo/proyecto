<?php

namespace App\Mail;

use App\Models\Usuario;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CodigoVerificacionMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Usuario $usuario, public string $codigo)
    {
    }

    public function build()
    {
        return $this->subject('Tu código de verificación · POS Extra')
            ->view('correos.codigo-verificacion');
    }
}
