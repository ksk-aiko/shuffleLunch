<?php

class Response
{
    private string $content = '';
    private int $statusCode = 200;
    private string $statusText = 'OK';

    public function setContent(string $content): void
    {
        $this->content = $content;
    }

    public function setStatusCode(int $statusCode): void
    {
        $this->statusCode = $statusCode;
    }

    public function setStatusText(string $statusText): void
    {
        $this->statusText = $statusText;
    }

    public function send(): void
    {
        header('HTTP/1.1 ' . $this->statusCode . ' ' . $this->statusText);
        echo $this->content;
    }
}