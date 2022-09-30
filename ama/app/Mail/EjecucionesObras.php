<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class EjecucionesObras extends Mailable
{
    use Queueable, SerializesModels;
    public $data;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($data)
    {
        $this->data->applicantsSCulminar = $data->applicantsSCulminar;
        $this->data->applicantsSEjecucion = $data->applicantsSEjecucion;

    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        //return $this->view('view.name');
        return $this->from('sender@example.com')
        ->subject('Sistema AMA')
        ->view('mails.ejecucionesobras');
    }
}
