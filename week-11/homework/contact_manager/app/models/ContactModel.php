<?php
// ============================================================================
// Contact Manager (OOP MVC) — ContactModel
// INS3064 · Homework 11 · Nguyen Long Vu (23070310)
// ============================================================================

declare(strict_types=1);

namespace App\Models;

class ContactModel extends Model
{
    private const ALLOWED_SORTS = ['name', 'email', 'phone', 'group_name', 'created_at'];

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getAll(string $search = '', string $sort = 'name', string $dir = 'ASC'): array
    {
        $sortCol = in_array($sort, self::ALLOWED_SORTS, true) ? $sort : 'name';
        $sortDir = strtoupper($dir) === 'DESC' ? 'DESC' : 'ASC';

        $where = '';
        $params = [];
        if ($search !== '') {
            $where = 'WHERE name LIKE :q1 OR email LIKE :q2';
            $like = '%' . $search . '%';
            $params[':q1'] = $like;
            $params[':q2'] = $like;
        }

        $sql = "SELECT id, name, email, phone, group_name, notes, created_at
                FROM contacts
                {$where}
                ORDER BY {$sortCol} {$sortDir}";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function countAll(): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM contacts');
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, name, email, phone, group_name, notes, created_at
             FROM contacts
             WHERE id = :id
             LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public function emailExists(string $email, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->db->prepare('SELECT id FROM contacts WHERE email = :email AND id != :id LIMIT 1');
            $stmt->execute([':email' => $email, ':id' => $excludeId]);
        } else {
            $stmt = $this->db->prepare('SELECT id FROM contacts WHERE email = :email LIMIT 1');
            $stmt->execute([':email' => $email]);
        }
        return (bool) $stmt->fetch();
    }

    /**
     * @param array<string, ?string> $data
     */
    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO contacts (name, email, phone, group_name, notes)
             VALUES (:name, :email, :phone, :group_name, :notes)'
        );
        $stmt->execute([
            ':name'       => $data['name'],
            ':email'      => $data['email'],
            ':phone'      => $data['phone'],
            ':group_name' => $data['group_name'],
            ':notes'      => $data['notes'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    /**
     * @param array<string, ?string> $data
     */
    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE contacts
             SET name = :name, email = :email, phone = :phone, group_name = :group_name, notes = :notes
             WHERE id = :id'
        );
        return $stmt->execute([
            ':name'       => $data['name'],
            ':email'      => $data['email'],
            ':phone'      => $data['phone'],
            ':group_name' => $data['group_name'],
            ':notes'      => $data['notes'],
            ':id'         => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM contacts WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
