<?php

namespace App\Mail;

use App\Models\PortRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use PDF;

class RequestValidated extends Mailable
{
    use Queueable, SerializesModels;

    public $request;
    public $pdf;

    public function __construct(PortRequest $request, $pdf)
    {
        $this->request = $request;
        $this->pdf = $pdf;
    }

    public function build()
    {
        return $this->view('emails.request-validated')
                    ->subject('Votre demande a été validée')
                    ->attachData($this->pdf->output(), 'bon_' . $this->request->type . '_' . $this->request->passage_number . '.pdf');
    }
}