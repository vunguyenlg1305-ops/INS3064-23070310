<?php
$e = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
?>

<div class="page-head">
    <div>
        <h1>Products (AJAX)</h1>
        <p class="muted" id="product-count-info">Loading products...</p>
    </div>
    <div class="actions">
        <button type="button" id="open-add-modal" class="btn btn-primary">+ Quick Add (AJAX)</button>
        <a class="btn btn-secondary" href="index.php?route=/products/create">Standard Form</a>
    </div>
</div>

<div class="filter-bar">
    <input type="text" id="ajax-search" value="<?= $e($search) ?>" placeholder="Live search products (300ms debounce)...">
    <select id="ajax-category">
        <option value="">All Categories</option>
        <?php foreach ($categories as $cat): ?>
            <option value="<?= (int) $cat['id'] ?>" <?= $categoryId === (int) $cat['id'] ? 'selected' : '' ?>>
                <?= $e((string) $cat['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button type="button" id="ajax-reset" class="btn btn-secondary">Reset</button>
</div>

<div class="table-wrap" id="ajax-product-app">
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
        <tbody id="products-tbody">
            <?php foreach ($products as $p): ?>
                <?php require __DIR__ . '/_product_row.php'; ?>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- AJAX Add Product Modal -->
<div id="add-product-modal" class="modal-overlay" aria-hidden="true">
    <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="add-modal-title">
        <div class="modal-head">
            <h2 id="add-modal-title">Add New Product (AJAX)</h2>
            <button type="button" class="modal-close" aria-label="Close">&times;</button>
        </div>

        <div id="modal-errors" class="alert alert-error" style="display:none;"></div>

        <form id="ajax-add-form" enctype="multipart/form-data">
            <?= \App\Core\Csrf::field() ?>
            <div class="form-group">
                <label for="m-name">Product Name *</label>
                <input type="text" id="m-name" name="name" required>
            </div>
            <div class="form-group">
                <label for="m-category">Category</label>
                <select id="m-category" name="category_id">
                    <option value="">-- Uncategorized --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int) $cat['id'] ?>"><?= $e((string) $cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="m-price">Price (USD) *</label>
                <input type="number" id="m-price" name="price" step="0.01" min="0.01" required>
            </div>
            <div class="form-group">
                <label for="m-desc">Description</label>
                <textarea id="m-desc" name="description" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label for="m-image">Image (JPEG/PNG/GIF, max 2 MB)</label>
                <input type="file" id="m-image" name="image" accept=".jpg,.jpeg,.png,.gif,image/jpeg,image/png,image/gif">
            </div>
            <div class="actions">
                <button type="submit" class="btn btn-primary">Save Product</button>
                <button type="button" class="btn btn-secondary modal-close">Cancel</button>
            </div>
        </form>
    </div>
</div>
