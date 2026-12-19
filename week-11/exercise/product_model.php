<?php
// ============================================================================
// INS3064 - Session 11: Exercise A - ProductModel Class
// Student: Nguyen Long Vu (23070310)
// ============================================================================

declare(strict_types=1);
require_once __DIR__ . '/model.php';

class ProductModel extends Model
{
    public function __construct(PDO $pdo)
    {
        parent::__construct($pdo);
        $this->table = 'products';
    }

    /**
     * Validate product fields before insert/update.
     *
     * @param array<string, mixed> $data
     * @return array<int, string>
     */
    public function validate(array $data): array
    {
        $errors = [];

        $name = trim((string) ($data['name'] ?? ''));
        if ($name === '') {
            $errors[] = 'Product name must not be empty.';
        }

        $price = $data['price'] ?? null;
        if ($price === null || !is_numeric($price) || (float) $price <= 0) {
            $errors[] = 'Price must be a positive number.';
        }

        $stock = $data['stock'] ?? 0;
        if (!is_numeric($stock) || (int) $stock < 0 || (string) (int) $stock !== trim((string) $stock)) {
            $errors[] = 'Stock must be a non-negative integer.';
        }

        return $errors;
    }

    /**
     * @param array<string, mixed> $data
     * @throws InvalidArgumentException
     */
    public function create(array $data): int
    {
        $errors = $this->validate($data);
        if (!empty($errors)) {
            throw new InvalidArgumentException(implode(' | ', $errors));
        }
        $data['name'] = trim((string) $data['name']);
        $data['price'] = (float) $data['price'];
        $data['stock'] = (int) ($data['stock'] ?? 0);

        return parent::create($data);
    }

    /**
     * @param array<string, mixed> $data
     * @throws InvalidArgumentException
     */
    public function update(int $id, array $data): bool
    {
        $errors = $this->validate($data);
        if (!empty($errors)) {
            throw new InvalidArgumentException(implode(' | ', $errors));
        }
        $data['name'] = trim((string) $data['name']);
        $data['price'] = (float) $data['price'];
        $data['stock'] = (int) ($data['stock'] ?? 0);

        return parent::update($id, $data);
    }
}
