<?php
declare(strict_types=1);

namespace App\Http;

final readonly class Response
{
    /**
     * @param array<string, string> $headers
     */
    public function __construct(
        public string $body = '',
        public int $status = 200,
        public array $headers = ['Content-Type' => 'text/html; charset=UTF-8'],
    ) {}

    public static function html(string $body, int $status = 200, array $headers = []): self
    {
        return new self(
            body: $body,
            status: $status,
            headers: ['Content-Type' => 'text/html; charset=UTF-8'] + $headers,
        );
    }

    public static function redirect(string $location, int $status = 303): self
    {
        return new self(
            body: '',
            status: $status,
            headers: ['Location' => $location],
        );
    }

    public function send(): never
    {
        http_response_code($this->status);
        foreach ($this->headers as $name => $value) {
            header($name . ': ' . $value);
        }
        echo $this->body;
        exit;
    }
}