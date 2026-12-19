<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;
use finfo;
use Throwable;

class ApiController
{
    private const MAX_UPLOAD_BYTES = 2 * 1024 * 1024;
    private const UPLOAD_DIR = __DIR__ . '/../../public/uploads/';

    private ProductModel $productModel;
    private CategoryModel $categoryModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->categoryModel = new CategoryModel();
    }

    public function categories(): void
    {
        try {
            $this->json(200, [
                'success' => true,
                'data'    => $this->categoryModel->getAll(),
                'message' => 'Categories fetched successfully.',
            ]);
        } catch (Throwable $ex) {
            $this->json(500, ['success' => false, 'message' => 'Unable to load categories.']);
        }
    }

    public function listProducts(): void
    {
        try {
            $search = trim((string) ($_GET['search'] ?? $_GET['q'] ?? ''));
            $catRaw = filter_input(INPUT_GET, 'category_id', FILTER_VALIDATE_INT);
            $categoryId = ($catRaw && $catRaw > 0) ? $catRaw : null;

            $total = $this->productModel->countFiltered($search, $categoryId);
            $products = $this->productModel->getFilteredPaginated($search, $categoryId, 100, 0);

            $this->json(200, [
                'success' => true,
                'data'    => [
                    'products' => $products,
                    'total'    => $total,
                ],
                'message' => 'Products loaded successfully.',
            ]);
        } catch (Throwable $ex) {
            $this->json(500, ['success' => false, 'message' => 'Unable to load products.']);
        }
    }

    public function createProduct(): void
    {
        try {
            $name        = trim((string) ($_POST['name'] ?? ''));
            $description = trim((string) ($_POST['description'] ?? ''));
            $priceRaw    = trim((string) ($_POST['price'] ?? ''));
            $catRaw      = trim((string) ($_POST['category_id'] ?? ''));
            $errors      = [];

            if ($name === '') {
                $errors['name'] = 'Product name is required.';
            } elseif (strlen($name) > 200) {
                $errors['name'] = 'Name must be 200 characters or fewer.';
            }

            if ($priceRaw === '' || !is_numeric($priceRaw) || (float) $priceRaw <= 0) {
                $errors['price'] = 'Price must be a positive number.';
            }

            $categoryId = null;
            if ($catRaw !== '') {
                if (!ctype_digit($catRaw) || $this->categoryModel->findById((int) $catRaw) === null) {
                    $errors['category_id'] = 'Selected category does not exist.';
                } else {
                    $categoryId = (int) $catRaw;
                }
            }

            $imageName = null;
            if (empty($errors) && isset($_FILES['image']) && ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                $upload = $this->handleUpload($_FILES['image']);
                if ($upload['error'] !== null) {
                    $errors['image'] = $upload['error'];
                } else {
                    $imageName = $upload['filename'];
                }
            }

            if (!empty($errors)) {
                $this->json(400, [
                    'success' => false,
                    'errors'  => $errors,
                    'message' => 'Validation failed.',
                ]);
            }

            $newId = $this->productModel->create([
                'name'        => $name,
                'description' => $description !== '' ? $description : null,
                'price'       => (float) $priceRaw,
                'category_id' => $categoryId,
                'image'       => $imageName,
            ]);

            $product = $this->productModel->findById($newId);

            $this->json(201, [
                'success' => true,
                'data'    => $product,
                'product' => $product,
                'message' => 'Product created successfully.',
            ]);
        } catch (Throwable $ex) {
            $this->json(500, ['success' => false, 'message' => 'Server error while creating product.']);
        }
    }

    public function deleteProduct(int $id): void
    {
        try {
            $product = $this->productModel->findById($id);
            if ($product === null) {
                $this->json(404, ['success' => false, 'message' => 'Product not found.']);
            }

            $this->productModel->delete($id);
            if (!empty($product['image'])) {
                $path = self::UPLOAD_DIR . basename((string) $product['image']);
                if (is_file($path)) {
                    @unlink($path);
                }
            }

            $this->json(200, [
                'success' => true,
                'data'    => ['id' => $id],
                'message' => 'Product deleted successfully.',
            ]);
        } catch (Throwable $ex) {
            $this->json(500, ['success' => false, 'message' => 'Server error while deleting product.']);
        }
    }

    /**
     * @return array{filename: ?string, error: ?string}
     */
    private function handleUpload(array $file): array
    {
        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            return ['filename' => null, 'error' => 'File upload failed.'];
        }
        if (($file['size'] ?? 0) > self::MAX_UPLOAD_BYTES) {
            return ['filename' => null, 'error' => 'Image must not exceed 2 MB.'];
        }

        $tmpPath = (string) ($file['tmp_name'] ?? '');
        if ($tmpPath === '' || !is_uploaded_file($tmpPath)) {
            return ['filename' => null, 'error' => 'Invalid upload source.'];
        }

        $ext = strtolower(pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif'], true)) {
            return ['filename' => null, 'error' => 'Allowed extensions: jpg, jpeg, png, gif.'];
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($tmpPath);
        $allowedMimes = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif'];
        if (!is_string($mime) || !isset($allowedMimes[$mime]) || @getimagesize($tmpPath) === false) {
            return ['filename' => null, 'error' => 'Only valid JPEG, PNG, and GIF images are allowed.'];
        }

        if (!is_dir(self::UPLOAD_DIR)) {
            @mkdir(self::UPLOAD_DIR, 0755, true);
        }

        $safeName = bin2hex(random_bytes(16)) . '.' . $allowedMimes[$mime];
        if (!move_uploaded_file($tmpPath, self::UPLOAD_DIR . $safeName)) {
            return ['filename' => null, 'error' => 'Unable to store uploaded image.'];
        }

        return ['filename' => $safeName, 'error' => null];
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function json(int $status, array $payload): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload);
        exit;
    }
}
