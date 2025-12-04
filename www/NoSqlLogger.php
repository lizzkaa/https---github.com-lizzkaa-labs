<?php

// NoSqlLogger.php — дублирование заявок в NoSQL
require_once __DIR__ . '/RedisExample.php';
require_once __DIR__ . '/ElasticExample.php';
require_once __DIR__ . '/ClickhouseExample.php';

class NoSqlLogger
{
    public static function logVolunteer(array $data): array
    {
        $results = [];

        // 🔴 Redis
        try {
            $redis = new RedisExample();
            $key = 'volunteer:' . uniqid();
            $payload = json_encode($data, JSON_UNESCAPED_UNICODE);
            $redis->setValue($key, $payload);
            // TTL 1 час (через webdis — команда EXPIRE)
            $redis->client->get("EXPIRE/$key/3600");
            $results['redis'] = "✅ Redis saved: $key";
        } catch (\Exception $e) {
            $results['redis'] = "⚠️ Redis skipped: " . $e->getMessage();
        }

        // 🔍 Elasticsearch
        try {
            $elastic = new ElasticExample();
            $id = uniqid('v_');
            $elastic->indexDocument('volunteers_lab2', $id, $data);
            $results['elasticsearch'] = "✅ ES indexed: $id";
        } catch (\Exception $e) {
            $results['elasticsearch'] = "⚠️ ES skipped: " . $e->getMessage();
        }

        // ⚡ ClickHouse
        try {
            $click = new ClickhouseExample();
            // Создаём таблицу один раз
            $click->query("
                CREATE TABLE IF NOT EXISTS volunteers_ch (
                    id String,
                    name String,
                    age UInt8,
                    direction String,
                    experience UInt8,
                    help_type String,
                    created_at DateTime
                ) ENGINE = MergeTree() ORDER BY created_at
            ");
            // Вставляем
            $sql = sprintf(
                "INSERT INTO volunteers_ch VALUES ('%s', '%s', %d, '%s', %d, '%s', now())",
                uniqid('ch_'),
                addslashes($data['name']),
                $data['age'],
                $data['direction'],
                $data['experience'] ? 1 : 0,
                $data['help_type']
            );
            $click->query($sql);
            $results['clickhouse'] = "✅ CH inserted";
        } catch (\Exception $e) {
            $results['clickhouse'] = "⚠️ CH skipped: " . $e->getMessage();
        }

        return $results;
    }
}