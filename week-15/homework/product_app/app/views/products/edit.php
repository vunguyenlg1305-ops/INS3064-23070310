<?php $e = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); ?>

<div class="page-head">
    <h1>Edit Product</h1>
    <a class="btn btn-secondary" href="index.php?route=/">&larr; Back to Products</a>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <ul><?php foreach ($errors as $err): ?><li><?= $e((string) $err) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<form class="form-card" method="POST" action="index.php?route=/products/update" enctype="multipart/form-data">
    <?= \App\Core\Csrf::field() ?>
    <input type="hidden" name="id" value="<?= $e((string) ($form['id'] ?? $product['id'])) ?>">
    <div class="form-group">
        <label for="name">Product Name *</label>
        <input type="text" id="name" name="name" value="<?= $e((string) ($form['name'] ?? '')) ?>" required>
    </div>
    <div class="form-group">
        <label for="category_id">Category</label>
        <select id="category_id" name="category_id">
            <option value="">-- Uncategorized --</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= (int) $cat['id'] ?>" <?= ($form['category_id'] ?? '') === (string) $cat['id'] ? 'selected' : '' ?>>
                    <?= $e((string) $cat['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <label for="price">Price (USD) *</label>
        <input type="number" id="price" name="price" step="0.01" min="0.01" value="<?= $e((string) ($form['price'] ?? '')) ?>" required>
    </div>
    <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4"><?= $e((string) ($form['description'] ?? '')) ?></textarea>
    </div>
    <div class="form-group">
        <label for="image">Replace Image (JPEG, PNG, GIF — max 2 MB)</label>
        <?php if (!empty($product['image'])): ?>
            <div style="margin-bottom: 8px;">
                <img class="thumb-lg" src="uploads/<?= $e((string) $product['image']) ?>" alt="Current image" style="max-width: 160px;">
            </div>
        <?php endif; ?>
        <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.gif,image/jpeg,image/png,image/gif">
    </div>
    <div class="actions">
        <button type="submit" class="btn btn-primary">Save Changes</button>
        <a class="btn btn-secondary" href="index.php?route=/">Cancel</a>
    </div>
</form>
