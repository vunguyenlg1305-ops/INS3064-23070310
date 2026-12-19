<?php $e = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); ?>

<div class="confirm-card">
    <h2>Are you sure you want to delete this contact?</h2>
    <p class="confirm-note">This action cannot be undone.</p>

    <dl class="detail-list">
        <dt>Name</dt>
        <dd><?= $e((string) $contact['name']) ?></dd>
        <dt>Email</dt>
        <dd><?= $e((string) ($contact['email'] ?? '—')) ?></dd>
        <dt>Phone</dt>
        <dd><?= $e((string) ($contact['phone'] ?? '—')) ?></dd>
        <dt>Group</dt>
        <dd><?= $e((string) ($contact['group_name'] ?? 'General')) ?></dd>
    </dl>

    <form method="POST" action="index.php?route=/delete" class="form-actions">
        <input type="hidden" name="id" value="<?= (int) $contact['id'] ?>">
        <button type="submit" class="btn btn-danger">Yes, Delete Contact</button>
        <a href="index.php?route=/" class="btn btn-secondary">Cancel</a>
    </form>
</div>
