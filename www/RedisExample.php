<?php

use GuzzleHttp\Client;

class RedisExample
{
    public Client $client;

    public function __construct()
    {
        $this->client = new Client([
            'base_uri' => 'http://lab2_webdis:7379/',
            'timeout' => 3,
            'http_errors' => false
        ]);
    }

    public function setValue(string $key, string $value): void
    {
        $this->client->get("SET/{$key}/" . urlencode($value));
    }

    public function getValue(string $key): ?string
    {
        $res = $this->client->get("GET/{$key}");
        if ($res->getStatusCode() !== 200) return null;
        $body = $res->getBody()->getContents();
        $data = json_decode($body, true);
        return $data['GET'] ?? null;
    }
}