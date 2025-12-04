<?php
require_once __DIR__ . '/vendor/autoload.php';
use GuzzleHttp\Client;

class ApiClient {
    private Client $client;

    public function __construct() {
        $this->client = new Client([
            'timeout' => 10,
            'connect_timeout' => 5,
            'headers' => [
                'User-Agent' => 'VolunteerLab2/1.0 (contact: lizka@example.com)'
            ]
        ]);
    }

    public function request(string $url): array {
        try {
            $response = $this->client->get($url, [
                'http_errors' => false
            ]);

            $statusCode = $response->getStatusCode();
            $body = $response->getBody()->getContents();

            if ($statusCode !== 200) {
                return ['error' => "HTTP $statusCode", 'body' => substr($body, 0, 200)];
            }

            $data = json_decode($body, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                return ['error' => 'Invalid JSON: ' . json_last_error_msg(), 'raw' => substr($body, 0, 500)];
            }

            return $data;
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }
}