<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\CategoryModel;

class CategoryController
{
    private CategoryModel $model;

    public function __construct()
    {
        $this->model = new CategoryModel();
    }

    public function index(): void
    {
        $this->render('categories/index', [
            'pageTitle'  => 'Categories',
            'activeNav'  => 'categories',
            'categories' => $this->model->getAll(),
        ]);
    }

    public function create(): void
    {
        $this->render('categories/create', [
            'pageTitle' => 'Add Category',
            'activeNav' => 'categories',
            'errors'    => [],
            'form'      => ['name' => '', 'description' => ''],
        ]);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?route=/categories/create');
        }

        $name = trim((string) ($_POST['name'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $errors = [];

        if ($name === '') {
            $errors[] = 'Category name is required.';
        } elseif (strlen($name) > 100) {
            $errors[] = 'Category name must be 100 characters or fewer.';
        }

        if (!empty($errors)) {
            $this->render('categories/create', [
                'pageTitle' => 'Add Category',
                'activeNav' => 'categories',
                'errors'    => $errors,
                'form'      => ['name' => $name, 'description' => $description],
            ]);
            return;
        }

        $this->model->create($name, $description !== '' ? $description : null);
        $this->setFlash('success', 'Category created successfully!');
        $this->redirect('index.php?route=/categories');
    }

    public function edit(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $category = ($id && $id > 0) ? $this->model->findById($id) : null;

        if ($category === null) {
            $this->setFlash('error', 'Category not found.');
            $this->redirect('index.php?route=/categories');
        }

        $this->render('categories/edit', [
            'pageTitle' => 'Edit Category',
            'activeNav' => 'categories',
            'category'  => $category,
            'errors'    => [],
            'form'      => [
                'id'          => (string) $category['id'],
                'name'        => (string) $category['name'],
                'description' => (string) ($category['description'] ?? ''),
            ],
        ]);
    }

    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?route=/categories');
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $category = ($id && $id > 0) ? $this->model->findById($id) : null;
        if ($category === null) {
            $this->setFlash('error', 'Category not found.');
            $this->redirect('index.php?route=/categories');
        }

        $name = trim((string) ($_POST['name'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $errors = [];

        if ($name === '') {
            $errors[] = 'Category name is required.';
        } elseif (strlen($name) > 100) {
            $errors[] = 'Category name must be 100 characters or fewer.';
        }

        if (!empty($errors)) {
            $this->render('categories/edit', [
                'pageTitle' => 'Edit Category',
                'activeNav' => 'categories',
                'category'  => $category,
                'errors'    => $errors,
                'form'      => ['id' => (string) $id, 'name' => $name, 'description' => $description],
            ]);
            return;
        }

        $this->model->update($id, $name, $description !== '' ? $description : null);
        $this->setFlash('success', 'Category updated successfully!');
        $this->redirect('index.php?route=/categories');
    }

    public function delete(): void
    {
        $id = $_SERVER['REQUEST_METHOD'] === 'POST'
            ? filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT)
            : filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        $category = ($id && $id > 0) ? $this->model->findById($id) : null;
        if ($category === null) {
            $this->setFlash('error', 'Category not found.');
            $this->redirect('index.php?route=/categories');
        }

        $productCount = $this->model->countProducts($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->delete($id);
            $msg = $productCount > 0
                ? "Category \"{$category['name']}\" deleted. {$productCount} product(s) are now Uncategorized."
                : "Category \"{$category['name']}\" deleted successfully!";
            $this->setFlash('success', $msg);
            $this->redirect('index.php?route=/categories');
        }

        $this->render('categories/delete', [
            'pageTitle'    => 'Delete Category',
            'activeNav'    => 'categories',
            'category'     => $category,
            'productCount' => $productCount,
        ]);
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
