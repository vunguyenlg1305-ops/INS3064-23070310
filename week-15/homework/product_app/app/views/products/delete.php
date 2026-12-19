<?php $e = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); ?>

<div class="page-head">
    <h1>Delete Product</h1>
    <a class="btn btn-secondary" href="index.php?route=/">&larr; Back to Products</a>
</div>

<div class="form-card">
    <p>Are you sure you want to permanently delete <strong><?= $e((string) $product['name']) ?></strong> ($<?= $e(number_format((float) $product['price'], 2)) ?>)?</p>
    <p class="muted">Category: <?= $e((string) ($product['category_name'] ?? 'Uncategorized')) ?></p>
    <form method="POST" action="index.php?route=/products/delete" class="actions">
    <?= \App\Core\Csrf::field() ?>
        <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">
        <button type="submit" class="btn btn-danger">Confirm Delete</button>
        <a class="btn btn-secondary" href="index.php?route=/">Cancel</a>
    </form>
</div>
