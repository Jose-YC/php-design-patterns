<?php

namespace App\patterns\structural\facade;

class MailerFacade {
    private SMTPConecction $conection;
    private MessageBuilder $message;
    private MailSender $mailer;


    public function __construct()
    {
        $this->conection = new SMTPConecction();
        $this->message = new MessageBuilder();
        $this->mailer = new MailSender();
    }

    public function send(string $username, string $password, string $message)
    {
        $this->conection->authenticate($username, $password);
        $this->message->setContent($message);
        $this->mailer->sendEmail($this->conection, $this->message);
    }


   
}