<?php
// ============================================================================
// INS3064 - Session 10: PHP with MySQL (In-Class Exercise A, B, C)
// Student: Nguyen Long Vu (23070310)
// Database: store_db (see store_db_setup.sql)
// Features:
//   - Exercise A: PDO Connect & Read (ERRMODE_EXCEPTION, FETCH_ASSOC)
//   - Exercise B: Full CRUD routed via ?action=list|add|edit|delete
//   - Exercise C: Parameterized search & pagination (10 per page)
// ============================================================================

error_reporting(E_ALL);
ini_set('display_errors', '0');
session_start();

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function setFlash(string $type, string $message): void
{
    $_SESSION['ex10_flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    if (!isset($_SESSION['ex10_flash'])) {
        return null;
    }
    $flash = $_SESSION['ex10_flash'];
    unset($_SESSION['ex10_flash']);
    return $flash;
}

// ----------------------------------------------------------------------------
// PDO Database Connection
// ----------------------------------------------------------------------------
$host = 'localhost';
$dbname = 'store_db';
$username = 'root';
$password = '';

$pdo = null;
$dbError = '';

try {
    $dsn = "mysql:host={$host};dbname={$dbname};charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $ex) {
    $dbError = 'Unable to connect to the database. Please make sure MySQL is running and store_db_setup.sql has been imported.';
}

$action = $_GET['action'] ?? 'list';
$errors = [];
$form = [
    'id' => '',
    'name' => '',
    'description' => '',
    'price' => '',
    'stock' => '0',
    'category' => '',
];

// ----------------------------------------------------------------------------
// Validation Helper
// ----------------------------------------------------------------------------
function validateProductInput(array $post): array
{
    $name = trim((string) ($post['name'] ?? ''));
    $description = trim((string) ($post['description'] ?? ''));
    $priceRaw = trim((string) ($post['price'] ?? ''));
    $stockRaw = trim((string) ($post['stock'] ?? '0'));
    $category = trim((string) ($post['category'] ?? ''));
    $errs = [];

    if ($name === '') {
        $errs[] = 'Product name is required.';
    } elseif (strlen($name) > 100) {
        $errs[] = 'Product name must be 100 characters or fewer.';
    }

    if ($priceRaw === '' || !is_numeric($priceRaw) || (float) $priceRaw <= 0) {
        $errs[] = 'Price must be a number greater than 0.';
    }

    if ($stockRaw === '' || !ctype_digit($stockRaw)) {
        $errs[] = 'Stock must be a non-negative whole number.';
    }

    return [
        'errors' => $errs,
        'data' => [
            'name' => $name,
            'description' => $description,
            'price' => $priceRaw,
            'stock' => $stockRaw,
            'category' => $category,
        ],
    ];
}

// ----------------------------------------------------------------------------
// Route Actions (Only if DB connected)
// ----------------------------------------------------------------------------
if ($pdo !== null) {
    // DELETE (POST only)
    if ($action === 'delete') {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            if ($id && $id > 0) {
                $stmt = $pdo->prepare('DELETE FROM products WHERE id = :id');
                $stmt->execute([':id' => $id]);
                setFlash('success', 'Product deleted successfully.');
            } else {
                setFlash('error', 'Invalid product ID.');
            }
        } else {
            setFlash('error', 'Delete must be submitted via POST.');
        }
        header('Location: session10_exercise.php?action=list');
        exit;
    }

    // ADD (POST)
    if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $result = validateProductInput($_POST);
        $errors = $result['errors'];
        $form = array_merge($form, $result['data']);

        if (empty($errors)) {
            $stmt = $pdo->prepare(
                'INSERT INTO products (name, description, price, stock, category)
                 VALUES (:name, :description, :price, :stock, :category)'
            );
            $stmt->execute([
                ':name' => $form['name'],
                ':description' => $form['description'] !== '' ? $form['description'] : null,
                ':price' => (float) $form['price'],
                ':stock' => (int) $form['stock'],
                ':category' => $form['category'] !== '' ? $form['category'] : null,
            ]);
            setFlash('success', 'Product added successfully.');
            header('Location: session10_exercise.php?action=list');
            exit;
        }
    }

    // EDIT (GET loads record / POST updates record)
    if ($action === 'edit') {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            $result = validateProductInput($_POST);
            $errors = $result['errors'];
            $form = array_merge($form, $result['data']);
            $form['id'] = $id ? (string) $id : '';

            if (!$id || $id <= 0) {
                $errors[] = 'Invalid product ID.';
            }

            if (empty($errors)) {
                $stmt = $pdo->prepare(
                    'UPDATE products
                     SET name = :name, description = :description, price = :price, stock = :stock, category = :category
                     WHERE id = :id'
                );
                $stmt->execute([
                    ':name' => $form['name'],
                    ':description' => $form['description'] !== '' ? $form['description'] : null,
                    ':price' => (float) $form['price'],
                    ':stock' => (int) $form['stock'],
                    ':category' => $form['category'] !== '' ? $form['category'] : null,
                    ':id' => $id,
                ]);
                setFlash('success', 'Product updated successfully.');
                header('Location: session10_exercise.php?action=list');
                exit;
            }
        } else {
            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
            if (!$id || $id <= 0) {
                setFlash('error', 'Invalid product ID.');
                header('Location: session10_exercise.php?action=list');
                exit;
            }
            $stmt = $pdo->prepare('SELECT id, name, description, price, stock, category FROM products WHERE id = :id');
            $stmt->execute([':id' => $id]);
            $product = $stmt->fetch();
            if (!$product) {
                setFlash('error', 'Product not found.');
                header('Location: session10_exercise.php?action=list');
                exit;
            }
            $form = [
                'id' => (string) $product['id'],
                'name' => (string) $product['name'],
                'description' => (string) ($product['description'] ?? ''),
                'price' => (string) $product['price'],
                'stock' => (string) $product['stock'],
                'category' => (string) ($product['category'] ?? ''),
            ];
        }
    }
}

// ----------------------------------------------------------------------------
// List + Search + Pagination (Exercise A & C)
// ----------------------------------------------------------------------------
$products = [];
$search = trim((string) ($_GET['q'] ?? ''));
$perPage = 10;
$page = max(1, (int) ($_GET['page'] ?? 1));
$totalProducts = 0;
$totalPages = 1;
$offset = 0;

if ($pdo !== null && $action === 'list') {
    $whereSql = '';
    $params = [];
    if ($search !== '') {
        $whereSql = 'WHERE name LIKE :search';
        $params[':search'] = '%' . $search . '%';
    }

    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM products {$whereSql}");
    $countStmt->execute($params);
    $totalProducts = (int) $countStmt->fetchColumn();

    $totalPages = max(1, (int) ceil($totalProducts / $perPage));
    if ($page > $totalPages) {
        $page = $totalPages;
    }
    $offset = ($page - 1) * $perPage;

    $listSql = "SELECT id, name, description, price, stock, category FROM products {$whereSql} ORDER BY name ASC LIMIT :offset, :perPage";
    $listStmt = $pdo->prepare($listSql);
    if ($search !== '') {
        $listStmt->bindValue(':search', $params[':search'], PDO::PARAM_STR);
    }
    $listStmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $listStmt->bindValue(':perPage', $perPage, PDO::PARAM_INT);
    $listStmt->execute();
    $products = $listStmt->fetchAll();
}

$flash = getFlash();
$showFrom = $totalProducts > 0 ? $offset + 1 : 0;
$showTo = min($offset + $perPage, $totalProducts);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INS3064 Week 10 — PDO Product Manager</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 28px 16px;
            color: #1e293b;
        }
        .container {
            max-width: 960px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 10px;
            padding: 24px 28px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.08);
        }
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 14px;
            margin-bottom: 18px;
        }
        h1 {
            margin: 0;
            font-size: 1.45rem;
        }
        .subtitle {
            margin: 4px 0 0;
            color: #64748b;
            font-size: 0.9rem;
        }
        .btn {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            border: none;
            cursor: pointer;
        }
        .btn-primary { background: #2563eb; color: #fff; }
        .btn-primary:hover { background: #1d4ed8; }
        .btn-secondary { background: #e2e8f0; color: #334155; }
        .btn-danger { background: #dc2626; color: #fff; padding: 6px 10px; font-size: 0.85rem; }
        .btn-edit { background: #0f766e; color: #fff; padding: 6px 10px; font-size: 0.85rem; }
        .alert {
            padding: 11px 14px;
            border-radius: 6px;
            margin-bottom: 16px;
        }
        .alert-success { background: #ecfdf5; border: 1px solid #6ee7b7; color: #065f46; }
        .alert-error { background: #fef2f2; border: 1px solid #fca5a5; color: #991b1b; }
        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 14px;
        }
        .search-form {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        input, textarea {
            padding: 8px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 0.95rem;
            box-sizing: border-box;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        th { background: #f8fafc; color: #475569; }
        tbody tr:nth-child(even) { background: #f8fafc; }
        .actions { display: flex; gap: 6px; align-items: center; }
        .pagination {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            align-items: center;
        }
        .pagination a, .pagination span {
            padding: 6px 11px;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            text-decoration: none;
            color: #1e293b;
            font-size: 0.9rem;
        }
        .pagination .active {
            background: #2563eb;
            color: #fff;
            border-color: #2563eb;
            font-weight: 600;
        }
        .field { margin-bottom: 14px; }
        .field label { display: block; font-weight: 600; margin-bottom: 5px; }
        .field input, .field textarea { width: 100%; }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div>
                <h1>PDO Product Manager (<code>store_db</code>)</h1>
                <p class="subtitle">INS3064 · Week 10 Exercise A, B &amp; C · Nguyen Long Vu (23070310)</p>
            </div>
            <div>
                <?php if ($action === 'list'): ?>
                    <a class="btn btn-primary" href="session10_exercise.php?action=add">+ Add Product</a>
                <?php else: ?>
                    <a class="btn btn-secondary" href="session10_exercise.php?action=list">&larr; Back to List</a>
                <?php endif; ?>
            </div>
        </header>

        <?php if ($dbError !== ''): ?>
            <div class="alert alert-error"><?= e($dbError) ?></div>
        <?php endif; ?>

        <?php if ($flash !== null): ?>
            <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endif; ?>

        <?php if ($pdo !== null && $action === 'list'): ?>
            <div class="toolbar">
                <div>
                    Showing <strong><?= $showFrom ?>&ndash;<?= $showTo ?></strong> of <strong><?= $totalProducts ?></strong> products
                </div>
                <form class="search-form" method="GET" action="session10_exercise.php">
                    <input type="hidden" name="action" value="list">
                    <input type="text" name="q" value="<?= e($search) ?>" placeholder="Search by product name...">
                    <button class="btn btn-primary" type="submit">Search</button>
                    <?php if ($search !== ''): ?>
                        <a class="btn btn-secondary" href="session10_exercise.php?action=list">Clear</a>
                    <?php endif; ?>
                </form>
            </div>

            <?php if (empty($products)): ?>
                <p>No products found.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Category</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $row): ?>
                            <tr>
                                <td><?= (int) $row['id'] ?></td>
                                <td><?= e((string) $row['name']) ?></td>
                                <td>$<?= e(number_format((float) $row['price'], 2)) ?></td>
                                <td><?= (int) $row['stock'] ?></td>
                                <td><?= e((string) ($row['category'] ?? '—')) ?></td>
                                <td class="actions">
                                    <a class="btn btn-edit" href="session10_exercise.php?action=edit&amp;id=<?= (int) $row['id'] ?>">Edit</a>
                                    <form method="POST" action="session10_exercise.php?action=delete" onsubmit="return confirm('Delete this product?');">
                                        <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                        <button class="btn btn-danger" type="submit">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <?php if ($totalPages > 1): ?>
                    <nav class="pagination" aria-label="Pagination">
                        <?php if ($page > 1): ?>
                            <a href="?<?= e(http_build_query(['action' => 'list', 'q' => $search, 'page' => $page - 1])) ?>">&laquo; Previous</a>
                        <?php endif; ?>

                        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                            <?php if ($p === $page): ?>
                                <span class="active"><?= $p ?></span>
                            <?php else: ?>
                                <a href="?<?= e(http_build_query(['action' => 'list', 'q' => $search, 'page' => $p])) ?>"><?= $p ?></a>
                            <?php endif; ?>
                        <?php endfor; ?>

                        <?php if ($page < $totalPages): ?>
                            <a href="?<?= e(http_build_query(['action' => 'list', 'q' => $search, 'page' => $page + 1])) ?>">Next &raquo;</a>
                        <?php endif; ?>
                    </nav>
                <?php endif; ?>
            <?php endif; ?>

        <?php elseif ($pdo !== null && ($action === 'add' || $action === 'edit')): ?>
            <h2><?= $action === 'add' ? 'Add New Product' : 'Edit Product #' . e($form['id']) ?></h2>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <ul style="margin: 0 0 0 18px; padding: 0;">
                        <?php foreach ($errors as $err): ?>
                            <li><?= e($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="session10_exercise.php?action=<?= e($action) ?>">
                <?php if ($action === 'edit'): ?>
                    <input type="hidden" name="id" value="<?= e($form['id']) ?>">
                <?php endif; ?>
                <div class="field">
                    <label for="name">Name *</label>
                    <input type="text" id="name" name="name" value="<?= e($form['name']) ?>" required>
                </div>
                <div class="field">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="3"><?= e($form['description']) ?></textarea>
                </div>
                <div class="field">
                    <label for="price">Price (USD) *</label>
                    <input type="number" id="price" name="price" step="0.01" min="0.01" value="<?= e($form['price']) ?>" required>
                </div>
                <div class="field">
                    <label for="stock">Stock *</label>
                    <input type="number" id="stock" name="stock" step="1" min="0" value="<?= e($form['stock']) ?>" required>
                </div>
                <div class="field">
                    <label for="category">Category</label>
                    <input type="text" id="category" name="category" value="<?= e($form['category']) ?>" placeholder="e.g., Electronics, Books">
                </div>
                <button class="btn btn-primary" type="submit"><?= $action === 'add' ? 'Create Product' : 'Save Changes' ?></button>
                <a class="btn btn-secondary" href="session10_exercise.php?action=list">Cancel</a>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
