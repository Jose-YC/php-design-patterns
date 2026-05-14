<?php

namespace App\patterns\structural\facade;

class MessageBuilder
{
    private string $content;

    public function setContent(string $content): void
    {
        $this->content = $content;
    }

    public function getContent(): string
    {
        return $this->content;
    }
}