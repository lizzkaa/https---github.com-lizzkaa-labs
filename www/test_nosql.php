<?php
require_once __DIR__ . '/vendor/autoload.php';

use App\RedisExample;
use App\ElasticExample;
use App\ClickhouseExample;

echo "<pre style='font-family:monospace; background:#f4f4f4; padding:15px'>";
echo "<h2>🧪 Тест NoSQL API (Guzzle)</h2>";

// Redis
echo "\n--- 🔴 Redis (через webdis) ---\n";
$redis = new RedisExample();
echo $redis->setValue('test:user', json_encode(['name' => 'Иван', 'time' => date('c')])); echo "\n";
echo $redis->getValue('test:user'); echo "\n";

// Elasticsearch
echo "\n--- 🔍 Elasticsearch ---\n";
$elastic = new ElasticExample();
echo $elastic->indexDocument('volunteers_lab2', 'ivan_1', [
    'name' => 'Иван',
    'age' => 25,
    'direction' => 'kids',
    'timestamp' => date('c')
]); echo "\n";
echo $elastic->search('volunteers_lab2', ['direction' => 'kids']); echo "\n";

// ClickHouse
echo "\n--- ⚡ ClickHouse ---\n";
$click = new ClickhouseExample();
echo $click->query('SELECT count() FROM system.tables'); echo "\n";
echo $click->insertVolunteerData('Анна', 22); echo "\n";
echo $click->query('SELECT * FROM volunteers_clickhouse ORDER BY created_at DESC LIMIT 2'); echo "\n";

echo "</pre>";
echo "<p><a href='index.php'>← На главную (всё работает!)</a></p>";