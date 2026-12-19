<?php
$e = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$showFrom = $totalProducts > 0 ? $offset + 1 : 0;
$showTo = min($offset + $perPage, $totalProducts);
$pageUrl = static function (int $p) use ($search, $categoryId): string {
    $params = ['route' => '/', 'page' => $p];
    if ($search !== '') {
        $params['q'] = $search;
    }
    if ($categoryId !== null) {
        $params['category_id'] = $categoryId;
    }
    return 'index.php?' . http_build_query($params);
};
?>

<div class="page-head">
    <div>
        <h1>Products</h1>
        <p class="muted">Showing <strong><?= $showFrom ?>&ndash;<?= $showTo ?></strong> of <strong><?= (int) $totalProducts ?></strong> product(s)</p>
    </div>
    <a class="btn btn-primary" href="index.php?route=/products/create">+ Add New Product</a>
</div>

<form class="filter-bar" method="GET" action="index.php">
    <input type="hidden" name="route" value="/">
    <input type="text" name="q" value="<?= $e($search) ?>" placeholder="Search products by name...">
    <select name="category_id">
        <option value="">All Categories</option>
        <?php foreach ($categories as $cat): ?>
            <option value="<?= (int) $cat['id'] ?>" <?= $categoryId === (int) $cat['id'] ? 'selected' : '' ?>>
                <?= $e((string) $cat['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-primary">Filter</button>
    <?php if ($search !== '' || $categoryId !== null): ?>
        <a class="btn btn-secondary" href="index.php?route=/">Reset</a>
    <?php endif; ?>
</form>

<div class="table-wrap">
    <?php if (empty($products)): ?>
        <p class="muted">No products match your search criteria.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Updated</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                    <tr>
                        <td><?= (int) $p['id'] ?></td>
                        <td>
                            <div class="prod-cell">
                                <?php if (!empty($p['image'])): ?>
                                    <img class="thumb" src="uploads/<?= $e((string) $p['image']) ?>" alt="<?= $e((string) $p['name']) ?>">
                                <?php else: ?>
                                    <span class="thumb-placeholder">No img</span>
                                <?php endif; ?>
                                <a href="index.php?route=/products/show&amp;id=<?= (int) $p['id'] ?>"><strong><?= $e((string) $p['name']) ?></strong></a>
                            </div>
                        </td>
                        <td><span class="badge"><?= $e((string) ($p['category_name'] ?? 'Uncategorized')) ?></span></td>
                        <td>$<?= $e(number_format((float) $p['price'], 2)) ?></td>
                        <td><?= $e((string) $p['updated_at']) ?></td>
                        <td class="actions">
                            <a class="btn btn-sm btn-secondary" href="index.php?route=/products/show&amp;id=<?= (int) $p['id'] ?>">View</a>
                            <a class="btn btn-sm btn-edit" href="index.php?route=/products/edit&amp;id=<?= (int) $p['id'] ?>">Edit</a>
                            <a class="btn btn-sm btn-danger" href="index.php?route=/products/delete&amp;id=<?= (int) $p['id'] ?>">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php if ($totalPages > 1): ?>
            <nav class="pagination" aria-label="Pagination">
                <?php if ($page > 1): ?>
                    <a href="<?= $e($pageUrl($page - 1)) ?>">&laquo; Previous</a>
                <?php endif; ?>
                <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                    <?php if ($p === $page): ?>
                        <span class="active"><?= $p ?></span>
                    <?php else: ?>
                        <a href="<?= $e($pageUrl($p)) ?>"><?= $p ?></a>
                    <?php endif; ?>
                <?php endfor; ?>
                <?php if ($page < $totalPages): ?>
                    <a href="<?= $e($pageUrl($page + 1)) ?>">Next &raquo;</a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>
