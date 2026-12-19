<?php $e = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); ?>

<div class="page-head">
    <h1>Register Account</h1>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <ul><?php foreach ($errors as $err): ?><li><?= $e((string) $err) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<form class="form-card" method="POST" action="index.php?route=/register" novalidate>
    <?= \App\Core\Csrf::field() ?>
    <div class="form-group">
        <label for="username">Username *</label>
        <input type="text" id="username" name="username" value="<?= $e((string) ($username ?? '')) ?>" required>
    </div>
    <div class="form-group">
        <label for="email">Email *</label>
        <input type="email" id="email" name="email" value="<?= $e((string) ($email ?? '')) ?>" required>
    </div>
    <div class="form-group">
        <label for="password">Password (min 8 characters) *</label>
        <input type="password" id="password" name="password" required>
    </div>
    <div class="form-group">
        <label for="confirm_password">Confirm Password *</label>
        <input type="password" id="confirm_password" name="confirm_password" required>
    </div>
    <div class="actions">
        <button type="submit" class="btn btn-primary">Register</button>
        <a class="btn btn-secondary" href="index.php?route=/login">Back to Login</a>
    </div>
</form>
