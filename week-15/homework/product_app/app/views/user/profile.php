<?php $e = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); ?>

<div class="page-head">
    <h1>My Profile</h1>
    <div class="actions">
        <a class="btn btn-secondary" href="index.php?route=/change-password">Change Password</a>
        <a class="btn btn-secondary" href="index.php?route=/">&larr; Back to Products</a>
    </div>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <ul><?php foreach ($errors as $err): ?><li><?= $e((string) $err) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<form class="form-card" method="POST" action="index.php?route=/profile">
    <?= \App\Core\Csrf::field() ?>
    <div class="form-group">
        <label>Username</label>
        <input type="text" value="<?= $e((string) ($user['username'] ?? '')) ?>" disabled>
    </div>
    <div class="form-group">
        <label for="email">Email Address *</label>
        <input type="email" id="email" name="email" value="<?= $e((string) ($user['email'] ?? '')) ?>" required>
    </div>
    <div class="form-group">
        <label>Registered At</label>
        <input type="text" value="<?= $e((string) ($user['created_at'] ?? '')) ?>" disabled>
    </div>
    <div class="actions">
        <button type="submit" class="btn btn-primary">Update Email</button>
    </div>
</form>
