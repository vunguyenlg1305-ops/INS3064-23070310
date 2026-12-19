<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

class ProductModel extends Model
{
    /**
     * Count products matching search and optional category filter.
     */
    public function countFiltered(string $search = '', ?int $categoryId = null): int
    {
        [$where, $params] = $this->buildFilterClause($search, $categoryId);
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM products p {$where}");
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Fetch paginated products matching search and optional category filter.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getFilteredPaginated(string $search, ?int $categoryId, int $limit, int $offset): array
    {
        [$where, $params] = $this->buildFilterClause($search, $categoryId);

        $sql = "SELECT p.id, p.name, p.description, p.price, p.category_id, p.image, p.created_at, p.updated_at,
                       c.name AS category_name
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                {$where}
                ORDER BY p.id DESC
                LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $type = is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR;
            $stmt->bindValue($key, $value, $type);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT p.id, p.name, p.description, p.price, p.category_id, p.image, p.created_at, p.updated_at,
                    c.name AS category_name
             FROM products p
             LEFT JOIN categories c ON p.category_id = c.id
             WHERE p.id = :id
             LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    /**
     * @param array<string, mixed> $data
     */
    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO products (name, description, price, category_id, image)
             VALUES (:name, :description, :price, :category_id, :image)'
        );
        $stmt->execute([
            ':name'        => $data['name'],
            ':description' => $data['description'],
            ':price'       => $data['price'],
            ':category_id' => $data['category_id'],
            ':image'       => $data['image'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    /**
     * @param array<string, mixed> $data
     */
    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE products
             SET name = :name, description = :description, price = :price, category_id = :category_id, image = :image
             WHERE id = :id'
        );
        return $stmt->execute([
            ':name'        => $data['name'],
            ':description' => $data['description'],
            ':price'       => $data['price'],
            ':category_id' => $data['category_id'],
            ':image'       => $data['image'],
            ':id'          => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM products WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }

    /**
     * @return array{0: string, 1: array<string, mixed>}
     */
    private function buildFilterClause(string $search, ?int $categoryId): array
    {
        $clauses = [];
        $params = [];

        if ($search !== '') {
            $clauses[] = 'p.name LIKE :search';
            $params[':search'] = '%' . $search . '%';
        }
        if ($categoryId !== null && $categoryId > 0) {
            $clauses[] = 'p.category_id = :category_id';
            $params[':category_id'] = $categoryId;
        }

        $where = empty($clauses) ? '' : 'WHERE ' . implode(' AND ', $clauses);
        return [$where, $params];
    }
}
