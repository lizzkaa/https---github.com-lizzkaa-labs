<?php

use GuzzleHttp\Client;

class ClickhouseExample
{
    public Client $client;

    public function __construct()
    {
        $this->client = new Client([
            'base_uri' => 'http://lab2_clickhouse:8123/',
            'timeout' => 3,
            'http_errors' => false
        ]);
    }

    public function query(string $sql): string
    {
        $res = $this->client->post('', ['body' => $sql]);
        return $res->getBody()->getContents();
    }
}