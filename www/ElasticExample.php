<?php

use GuzzleHttp\Client;

class ElasticExample
{
    public Client $client;

    public function __construct()
    {
        $this->client = new Client([
            'base_uri' => 'http://lab2_elastic:9200/',
            'timeout' => 5,
            'http_errors' => false,
            'headers' => ['Content-Type' => 'application/json']
        ]);
    }

    public function indexDocument(string $index, string $id, array $data): void
    {
        $this->client->put("$index/_doc/$id", ['json' => $data]);
    }
}