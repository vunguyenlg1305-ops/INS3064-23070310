<?php
// ============================================================================
// INS3064 - Session 11: Exercise A - Base Model Class
// Student: Nguyen Long Vu (23070310)
// ============================================================================

declare(strict_types=1);

class Model
{
    protected PDO $pdo;
    protected string $table = '';

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function findAll(): array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM `{$this->table}` ORDER BY id ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * @return array<string, mixed>|false
     */
    public function findById(int $id): array|false
    {
        $stmt = $this->pdo->prepare("SELECT * FROM `{$this->table}` WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /**
     * @param array<string, mixed> $data
     */
    public function create(array $data): int
    {
        $columns = array_keys($data);
        $colList = implode(', ', array_map(static fn(string $c): string => "`{$c}`", $columns));
        $placeholders = implode(', ', array_map(static fn(string $c): string => ":{$c}", $columns));

        $sql = "INSERT INTO `{$this->table}` ({$colList}) VALUES ({$placeholders})";
        $stmt = $this->pdo->prepare($sql);

        $params = [];
        foreach ($data as $key => $value) {
            $params[":{$key}"] = $value;
        }
        $stmt->execute($params);

        return (int) $this->pdo->lastInsertId();
    }

    /**
     * @param array<string, mixed> $data
     */
    public function update(int $id, array $data): bool
    {
        $assignments = [];
        $params = [':id' => $id];

        foreach ($data as $key => $value) {
            $assignments[] = "`{$key}` = :{$key}";
            $params[":{$key}"] = $value;
        }

        $setClause = implode(', ', $assignments);
        $sql = "UPDATE `{$this->table}` SET {$setClause} WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM `{$this->table}` WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
