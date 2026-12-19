<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;
use finfo;

class ProductController
{
    private const PER_PAGE = 10;
    private const MAX_UPLOAD_BYTES = 2 * 1024 * 1024;
    private const UPLOAD_DIR = __DIR__ . '/../../public/uploads/';

    private ProductModel $productModel;
    private CategoryModel $categoryModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->categoryModel = new CategoryModel();
    }

    public function index(): void
    {
        $search = trim((string) (filter_input(INPUT_GET, 'q', FILTER_UNSAFE_RAW) ?? ''));
        $catRaw = filter_input(INPUT_GET, 'category_id', FILTER_VALIDATE_INT);
        $categoryId = ($catRaw && $catRaw > 0) ? $catRaw : null;
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $totalProducts = $this->productModel->countFiltered($search, $categoryId);
        $totalPages = max(1, (int) ceil($totalProducts / self::PER_PAGE));
        if ($page > $totalPages) {
            $page = $totalPages;
        }
        $offset = ($page - 1) * self::PER_PAGE;

        $products = $this->productModel->getFilteredPaginated($search, $categoryId, self::PER_PAGE, $offset);
        $categories = $this->categoryModel->getAll();

        $this->render('products/index', [
            'pageTitle'     => 'Products',
            'activeNav'     => 'products',
            'products'      => $products,
            'categories'    => $categories,
            'search'        => $search,
            'categoryId'    => $categoryId,
            'page'          => $page,
            'totalPages'    => $totalPages,
            'totalProducts' => $totalProducts,
            'offset'        => $offset,
            'perPage'       => self::PER_PAGE,
        ]);
    }

    public function show(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $product = ($id && $id > 0) ? $this->productModel->findById($id) : null;

        if ($product === null) {
            $this->setFlash('error', 'Product not found.');
            $this->redirect('index.php?route=/');
        }

        $this->render('products/show', [
            'pageTitle' => (string) $product['name'],
            'activeNav' => 'products',
            'product'   => $product,
        ]);
    }

    public function create(): void
    {
        $this->render('products/create', [
            'pageTitle'  => 'Add New Product',
            'activeNav'  => 'products',
            'categories' => $this->categoryModel->getAll(),
            'errors'     => [],
            'form'       => ['name' => '', 'description' => '', 'price' => '', 'category_id' => ''],
        ]);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?route=/products/create');
        }

        $categories = $this->categoryModel->getAll();
        [$data, $errors] = $this->validateProduct($_POST, $categories);

        $imageFilename = null;
        if (empty($errors) && isset($_FILES['image'])) {
            $upload = $this->handleUpload($_FILES['image']);
            if ($upload['error'] !== null) {
                $errors[] = $upload['error'];
            } else {
                $imageFilename = $upload['filename'];
            }
        }

        if (!empty($errors)) {
            $this->render('products/create', [
                'pageTitle'  => 'Add New Product',
                'activeNav'  => 'products',
                'categories' => $categories,
                'errors'     => $errors,
                'form'       => $data,
            ]);
            return;
        }

        $this->productModel->create([
            'name'        => $data['name'],
            'description' => $data['description'] !== '' ? $data['description'] : null,
            'price'       => (float) $data['price'],
            'category_id' => $data['category_id'] !== '' ? (int) $data['category_id'] : null,
            'image'       => $imageFilename,
        ]);

        $this->setFlash('success', 'Product created successfully!');
        $this->redirect('index.php?route=/');
    }

    public function edit(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $product = ($id && $id > 0) ? $this->productModel->findById($id) : null;

        if ($product === null) {
            $this->setFlash('error', 'Product not found.');
            $this->redirect('index.php?route=/');
        }

        $this->render('products/edit', [
            'pageTitle'  => 'Edit Product',
            'activeNav'  => 'products',
            'product'    => $product,
            'categories' => $this->categoryModel->getAll(),
            'errors'     => [],
            'form'       => [
                'id'          => (string) $product['id'],
                'name'        => (string) $product['name'],
                'description' => (string) ($product['description'] ?? ''),
                'price'       => (string) $product['price'],
                'category_id' => (string) ($product['category_id'] ?? ''),
            ],
        ]);
    }

    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?route=/');
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $product = ($id && $id > 0) ? $this->productModel->findById($id) : null;

        if ($product === null) {
            $this->setFlash('error', 'Product not found.');
            $this->redirect('index.php?route=/');
        }

        $categories = $this->categoryModel->getAll();
        [$data, $errors] = $this->validateProduct($_POST, $categories);
        $data['id'] = (string) $id;

        $currentImage = !empty($product['image']) ? (string) $product['image'] : null;
        $newImage = $currentImage;
        $uploadedNew = null;

        if (empty($errors) && isset($_FILES['image'])) {
            $upload = $this->handleUpload($_FILES['image']);
            if ($upload['error'] !== null) {
                $errors[] = $upload['error'];
            } elseif ($upload['filename'] !== null) {
                $uploadedNew = $upload['filename'];
                $newImage = $uploadedNew;
            }
        }

        if (!empty($errors)) {
            $this->render('products/edit', [
                'pageTitle'  => 'Edit Product',
                'activeNav'  => 'products',
                'product'    => $product,
                'categories' => $categories,
                'errors'     => $errors,
                'form'       => $data,
            ]);
            return;
        }

        $this->productModel->update($id, [
            'name'        => $data['name'],
            'description' => $data['description'] !== '' ? $data['description'] : null,
            'price'       => (float) $data['price'],
            'category_id' => $data['category_id'] !== '' ? (int) $data['category_id'] : null,
            'image'       => $newImage,
        ]);

        if ($uploadedNew !== null && $currentImage !== null) {
            $this->deleteImageFile($currentImage);
        }

        $this->setFlash('success', 'Product updated successfully!');
        $this->redirect('index.php?route=/');
    }

    public function delete(): void
    {
        $id = $_SERVER['REQUEST_METHOD'] === 'POST'
            ? filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT)
            : filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        $product = ($id && $id > 0) ? $this->productModel->findById($id) : null;

        if ($product === null) {
            $this->setFlash('error', 'Product not found.');
            $this->redirect('index.php?route=/');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->productModel->delete($id);
            if (!empty($product['image'])) {
                $this->deleteImageFile((string) $product['image']);
            }
            $this->setFlash('success', 'Product "' . $product['name'] . '" deleted successfully!');
            $this->redirect('index.php?route=/');
        }

        $this->render('products/delete', [
            'pageTitle' => 'Delete Product',
            'activeNav' => 'products',
            'product'   => $product,
        ]);
    }

    /**
     * @param array<string, mixed> $post
     * @param array<int, array<string, mixed>> $categories
     * @return array{0: array<string, string>, 1: array<int, string>}
     */
    private function validateProduct(array $post, array $categories): array
    {
        $name        = trim((string) ($post['name'] ?? ''));
        $description = trim((string) ($post['description'] ?? ''));
        $price       = trim((string) ($post['price'] ?? ''));
        $categoryId  = trim((string) ($post['category_id'] ?? ''));
        $errors      = [];

        if ($name === '') {
            $errors[] = 'Product name is required.';
        } elseif (strlen($name) > 200) {
            $errors[] = 'Product name must be 200 characters or fewer.';
        }

        if ($price === '' || !is_numeric($price) || (float) $price <= 0) {
            $errors[] = 'Price must be a positive number.';
        }

        if ($categoryId !== '') {
            $validIds = array_map(static fn(array $c): string => (string) $c['id'], $categories);
            if (!in_array($categoryId, $validIds, true)) {
                $errors[] = 'Selected category does not exist.';
            }
        }

        return [
            [
                'name'        => $name,
                'description' => $description,
                'price'       => $price,
                'category_id' => $categoryId,
            ],
            $errors,
        ];
    }

    /**
     * Validate both file extension and real MIME type (JPEG, PNG, GIF; max 2 MB).
     *
     * @return array{filename: ?string, error: ?string}
     */
    private function handleUpload(array $file): array
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return ['filename' => null, 'error' => null];
        }
        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            return ['filename' => null, 'error' => 'File upload failed. Please try again.'];
        }
        if (($file['size'] ?? 0) > self::MAX_UPLOAD_BYTES) {
            return ['filename' => null, 'error' => 'Image file size must not exceed 2 MB.'];
        }

        $tmpPath = (string) ($file['tmp_name'] ?? '');
        if ($tmpPath === '' || !is_uploaded_file($tmpPath)) {
            return ['filename' => null, 'error' => 'Invalid upload source.'];
        }

        $allowedExt = ['jpg', 'jpeg', 'png', 'gif'];
        $origExt = strtolower(pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));
        if (!in_array($origExt, $allowedExt, true)) {
            return ['filename' => null, 'error' => 'Invalid file extension. Allowed: JPG, JPEG, PNG, GIF.'];
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($tmpPath);
        $allowedMimes = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/gif'  => 'gif',
        ];
        if (!is_string($mime) || !isset($allowedMimes[$mime]) || @getimagesize($tmpPath) === false) {
            return ['filename' => null, 'error' => 'Invalid image file. Only genuine JPEG, PNG, and GIF images are allowed.'];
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

    private function deleteImageFile(string $filename): void
    {
        $path = self::UPLOAD_DIR . basename($filename);
        if (is_file($path)) {
            @unlink($path);
        }
    }

    /**
     * @param array<string, mixed> $data
     */
    private function render(string $viewName, array $data = []): void
    {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        extract($data, EXTR_SKIP);

        ob_start();
        require __DIR__ . '/../views/' . $viewName . '.php';
        $content = (string) ob_get_clean();

        require __DIR__ . '/../views/layout.php';
    }

    private function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    private function redirect(string $url): never
    {
        header('Location: ' . $url);
        exit;
    }
}
