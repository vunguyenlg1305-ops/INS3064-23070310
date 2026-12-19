<?php $e = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); ?>

<div class="page-head">
    <h1>Change Password</h1>
    <a class="btn btn-secondary" href="index.php?route=/profile">&larr; Back to Profile</a>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <ul><?php foreach ($errors as $err): ?><li><?= $e((string) $err) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<form class="form-card" method="POST" action="index.php?route=/change-password">
    <?= \App\Core\Csrf::field() ?>
    <div class="form-group">
        <label for="current_password">Current Password *</label>
        <input type="password" id="current_password" name="current_password" required>
    </div>
    <div class="form-group">
        <label for="new_password">New Password (min 8 characters) *</label>
        <input type="password" id="new_password" name="new_password" required>
    </div>
    <div class="form-group">
        <label for="confirm_password">Confirm New Password *</label>
        <input type="password" id="confirm_password" name="confirm_password" required>
    </div>
    <div class="actions">
        <button type="submit" class="btn btn-primary">Update Password</button>
        <a class="btn btn-secondary" href="index.php?route=/profile">Cancel</a>
    </div>
</form>
