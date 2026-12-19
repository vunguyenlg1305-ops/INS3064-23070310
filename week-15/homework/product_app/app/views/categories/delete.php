<?php $e = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); ?>

<div class="page-head">
    <h1>Delete Category</h1>
    <a class="btn btn-secondary" href="index.php?route=/categories">&larr; Back to Categories</a>
</div>

<div class="form-card">
    <p>Are you sure you want to delete category <strong><?= $e((string) $category['name']) ?></strong>?</p>
    <?php if ((int) $productCount > 0): ?>
        <div class="alert alert-warning">
            This category currently has <strong><?= (int) $productCount ?></strong> product(s).
            Deleting it will keep those products and set their category to <strong>Uncategorized</strong> (<code>ON DELETE SET NULL</code>).
        </div>
    <?php endif; ?>
    <form method="POST" action="index.php?route=/categories/delete" class="actions">
    <?= \App\Core\Csrf::field() ?>
        <input type="hidden" name="id" value="<?= (int) $category['id'] ?>">
        <button type="submit" class="btn btn-danger">Confirm Delete</button>
        <a class="btn btn-secondary" href="index.php?route=/categories">Cancel</a>
    </form>
</div>
