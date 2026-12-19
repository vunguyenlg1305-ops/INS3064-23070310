<?php
declare(strict_types=1);

namespace App\Models;

class UserModel extends Model
{
    /**
     * @return array<string, mixed>|null
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, username, email, password, remember_token, created_at FROM users WHERE id = :id LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findByIdentifier(string $identifier): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, username, email, password, remember_token, created_at
             FROM users
             WHERE username = :id1 OR email = :id2
             LIMIT 1'
        );
        $stmt->execute([':id1' => $identifier, ':id2' => $identifier]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findByRememberToken(string $tokenHash): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, username, email, created_at FROM users WHERE remember_token = :hash LIMIT 1'
        );
        $stmt->execute([':hash' => $tokenHash]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public function usernameExists(string $username): bool
    {
        $stmt = $this->db->prepare('SELECT id FROM users WHERE username = :u LIMIT 1');
        $stmt->execute([':u' => $username]);
        return (bool) $stmt->fetch();
    }

    public function emailExists(string $email, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->db->prepare('SELECT id FROM users WHERE email = :e AND id != :id LIMIT 1');
            $stmt->execute([':e' => $email, ':id' => $excludeId]);
        } else {
            $stmt = $this->db->prepare('SELECT id FROM users WHERE email = :e LIMIT 1');
            $stmt->execute([':e' => $email]);
        }
        return (bool) $stmt->fetch();
    }

    public function create(string $username, string $email, string $hashedPassword): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO users (username, email, password) VALUES (:u, :e, :p)'
        );
        $stmt->execute([':u' => $username, ':e' => $email, ':p' => $hashedPassword]);
        return (int) $this->db->lastInsertId();
    }

    public function updateEmail(int $id, string $email): bool
    {
        $stmt = $this->db->prepare('UPDATE users SET email = :e WHERE id = :id');
        return $stmt->execute([':e' => $email, ':id' => $id]);
    }

    public function updatePassword(int $id, string $hashedPassword): bool
    {
        $stmt = $this->db->prepare('UPDATE users SET password = :p WHERE id = :id');
        return $stmt->execute([':p' => $hashedPassword, ':id' => $id]);
    }

    public function setRememberToken(int $id, ?string $tokenHash): bool
    {
        $stmt = $this->db->prepare('UPDATE users SET remember_token = :t WHERE id = :id');
        return $stmt->execute([':t' => $tokenHash, ':id' => $id]);
    }
}
