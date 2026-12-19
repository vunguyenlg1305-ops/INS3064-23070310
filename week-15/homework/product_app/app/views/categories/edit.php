<?php $e = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); ?>

<div class="page-head">
    <h1>Edit Category</h1>
    <a class="btn btn-secondary" href="index.php?route=/categories">&larr; Back to Categories</a>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <ul><?php foreach ($errors as $err): ?><li><?= $e((string) $err) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<form class="form-card" method="POST" action="index.php?route=/categories/update">
    <?= \App\Core\Csrf::field() ?>
    <input type="hidden" name="id" value="<?= $e((string) ($form['id'] ?? $category['id'])) ?>">
    <div class="form-group">
        <label for="name">Category Name *</label>
        <input type="text" id="name" name="name" value="<?= $e((string) ($form['name'] ?? '')) ?>" required>
    </div>
    <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="3"><?= $e((string) ($form['description'] ?? '')) ?></textarea>
    </div>
    <div class="actions">
        <button type="submit" class="btn btn-primary">Save Changes</button>
        <a class="btn btn-secondary" href="index.php?route=/categories">Cancel</a>
    </div>
</form>
