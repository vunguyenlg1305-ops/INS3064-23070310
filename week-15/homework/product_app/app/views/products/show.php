<?php $e = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); ?>

<div class="page-head">
    <h1><?= $e((string) $product['name']) ?></h1>
    <div class="actions">
        <a class="btn btn-edit" href="index.php?route=/products/edit&amp;id=<?= (int) $product['id'] ?>">Edit</a>
        <a class="btn btn-danger" href="index.php?route=/products/delete&amp;id=<?= (int) $product['id'] ?>">Delete</a>
        <a class="btn btn-secondary" href="index.php?route=/">&larr; Back</a>
    </div>
</div>

<div class="detail-grid">
    <div>
        <?php if (!empty($product['image'])): ?>
            <img class="thumb-lg" src="uploads/<?= $e((string) $product['image']) ?>" alt="<?= $e((string) $product['name']) ?>">
        <?php else: ?>
            <div class="thumb-placeholder" style="width: 100%; height: 200px; font-size: 0.9rem;">No image uploaded</div>
        <?php endif; ?>
    </div>
    <div>
        <span class="badge"><?= $e((string) ($product['category_name'] ?? 'Uncategorized')) ?></span>
        <div class="price-lg">$<?= $e(number_format((float) $product['price'], 2)) ?></div>
        <p><?= nl2br($e((string) ($product['description'] ?? 'No description provided.'))) ?></p>
        <p class="muted">
            Created: <?= $e((string) $product['created_at']) ?><br>
            Updated: <?= $e((string) $product['updated_at']) ?>
        </p>
    </div>
</div>
