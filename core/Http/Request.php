<?php
namespace Core\Http;

class Request
{
    public function __construct(
        private readonly string $method,
        private readonly string $uri,
        private readonly array $get,
        private readonly array $post,
    ) {}

    public static function fromGlobals(): static
    {
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        return new static(
            method: strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET'),
            uri: rtrim($uri ?: '/', '/') ?: '/',
            get: $_GET,
            post: $_POST,
        );
    }

    public function method(): string { return $this->method; }
    public function uri(): string { return $this->uri; }
    public function isPost(): bool { return $this->method === 'POST'; }

    public function input(string $key, mixed $default = null): mixed
    {
        return $this->post[$key] ?? $this->get[$key] ?? $default;
    }
}
