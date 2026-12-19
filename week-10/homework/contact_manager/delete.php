<?php
// ============================================================================
// Contact Manager — Delete Confirmation & Processing Page
// INS3064 · Homework 10 · Nguyen Long Vu (23070310)
// ============================================================================

declare(strict_types=1);
require_once __DIR__ . '/config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
}

$contact = null;

if ($pdo !== null && $id && $id > 0) {
    $stmt = $pdo->prepare('SELECT id, name, email, phone, group_name FROM contacts WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $contact = $stmt->fetch();
}

if ($pdo !== null && $contact && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $deleteStmt = $pdo->prepare('DELETE FROM contacts WHERE id = :id');
    $deleteStmt->execute([':id' => $id]);
    setFlash('success', 'Contact "' . $contact['name'] . '" deleted successfully.');
    header('Location: index.php');
    exit;
}

renderHeader('Delete Contact', 'Confirm permanent deletion');
?>

<?php if ($dbConnectionError !== ''): ?>
    <div class="alert alert-error"><?= e($dbConnectionError) ?></div>
<?php elseif (!$contact): ?>
    <div class="alert alert-error">Contact not found.</div>
    <a href="index.php" class="btn btn-secondary">&larr; Back to Contacts</a>
<?php else: ?>
    <div class="confirm-card">
        <h2>Are you sure you want to delete this contact?</h2>
        <p class="confirm-note">This action cannot be undone.</p>

        <dl class="detail-list">
            <dt>Name</dt>
            <dd><?= e((string) $contact['name']) ?></dd>
            <dt>Email</dt>
            <dd><?= e((string) ($contact['email'] ?? '—')) ?></dd>
            <dt>Phone</dt>
            <dd><?= e((string) ($contact['phone'] ?? '—')) ?></dd>
            <dt>Group</dt>
            <dd><?= e((string) ($contact['group_name'] ?? 'General')) ?></dd>
        </dl>

        <form method="POST" action="delete.php?id=<?= (int) $id ?>" class="form-actions">
            <input type="hidden" name="id" value="<?= (int) $id ?>">
            <button type="submit" class="btn btn-danger">Yes, Delete Contact</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
<?php endif; ?>

<?php renderFooter(); ?>
