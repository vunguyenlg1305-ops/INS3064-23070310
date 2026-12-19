<?php $e = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); ?>

<div class="page-head">
    <h1>Login</h1>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-error"><?= $e((string) $error) ?></div>
<?php endif; ?>

<form class="form-card" method="POST" action="index.php?route=/login" novalidate>
    <?= \App\Core\Csrf::field() ?>
    <div class="form-group">
        <label for="identifier">Username or Email</label>
        <input type="text" id="identifier" name="identifier" value="<?= $e((string) ($identifier ?? '')) ?>" required>
    </div>
    <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
    </div>
    <div class="form-group" style="display:flex;align-items:center;gap:8px;">
        <input type="checkbox" id="remember_me" name="remember_me" value="1" style="width:auto;">
        <label for="remember_me" style="margin:0;font-weight:400;">Remember me for 30 days</label>
    </div>
    <div class="actions">
        <button type="submit" class="btn btn-primary">Login</button>
        <a class="btn btn-secondary" href="index.php?route=/register">Create Account</a>
    </div>
    <p class="muted" style="margin-top:14px;">Demo account: <code>demo</code> / <code>password123</code></p>
</form>
