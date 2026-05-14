<?php

namespace App\patterns\structural\facade;

class MailSender
{

    public function sendEmail(SMTPConecction $smtp, MessageBuilder $message): void
    {
        echo "Usando Coneccion: " . $smtp->getConection() . "\n";
        echo "Enviando email con el siguiente contenido: " . $message->getContent() . "\n";
    }
}