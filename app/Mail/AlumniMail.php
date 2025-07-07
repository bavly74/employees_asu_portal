<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AlumniMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    protected $mailMessage ;
    protected $data ;

    public function __construct($mailMessage , $data)
    {
        $this->mailMessage = $mailMessage ;
        $this->data = $data ;
   
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('basicdata::alumni.mail',[
            'messageMail'=>$this->mailMessage ,
            'data'=>$this->data
        ]);
    }
}
