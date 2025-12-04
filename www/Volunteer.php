<?php

class Volunteer {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function add(string $name, int $age, string $direction, bool $experience, string $help_type): void {
        // Проверим, не отправляли ли уже такую заявку за последние 5 сек
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) FROM volunteers 
            WHERE name = ? AND age = ? AND direction = ? AND help_type = ?
            AND created_at > NOW() - INTERVAL 10 SECOND
        ");
        $stmt->execute([$name, $age, $direction, $help_type]);
        if ($stmt->fetchColumn() > 0) {
            error_log("⚠️ Дубль заявки отклонён: $name");
            return; // не добавляем
        }

        // Иначе — добавляем
        $stmt = $this->pdo->prepare(
            "INSERT INTO volunteers (name, age, direction, experience, help_type) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([$name, $age, $direction, (int)$experience, $help_type]);
    }

    public function getAll(): array {
        $stmt = $this->pdo->query("SELECT * FROM volunteers ORDER BY created_at DESC");
        return $stmt->fetchAll();  // fetchAll() — не fetch()!
    }

    public function getAllOver18(): array {
        $stmt = $this->pdo->prepare("SELECT * FROM volunteers WHERE age > 18 ORDER BY created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll();  // ← fetchAll()!
    }

    public function getCount(): int {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM volunteers");
        return (int) $stmt->fetchColumn();  // ← fetchColumn()!
    }

    public function getCountByDirection(): array {
        $stmt = $this->pdo->query("
            SELECT direction, COUNT(*) as cnt 
            FROM volunteers 
            GROUP BY direction
        ");
        $result = [];
        while ($row = $stmt->fetch()) {  // ← fetch() в цикле
            $result[$row['direction']] = (int)$row['cnt'];
        }
        return $result;
    }
}