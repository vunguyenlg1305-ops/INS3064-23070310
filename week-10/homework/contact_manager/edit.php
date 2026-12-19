<?php
// ============================================================================
// Contact Manager — Edit Contact Page
// INS3064 · Homework 10 · Nguyen Long Vu (23070310)
// ============================================================================

declare(strict_types=1);
require_once __DIR__ . '/config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
}

$contact = null;
$errors = [];
$name = '';
$email = '';
$phone = '';
$groupName = 'General';
$notes = '';

if ($pdo !== null && $id && $id > 0) {
    $stmt = $pdo->prepare('SELECT id, name, email, phone, group_name, notes FROM contacts WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $contact = $stmt->fetch();

    if ($contact) {
        $name = (string) $contact['name'];
        $email = (string) ($contact['email'] ?? '');
        $phone = (string) ($contact['phone'] ?? '');
        $groupName = (string) ($contact['group_name'] ?? 'General');
        $notes = (string) ($contact['notes'] ?? '');
    }
}

if ($pdo !== null && $contact && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $phone = trim((string) ($_POST['phone'] ?? ''));
    $groupName = trim((string) ($_POST['group_name'] ?? 'General'));
    $notes = trim((string) ($_POST['notes'] ?? ''));

    if ($name === '') {
        $errors[] = 'Name is required.';
    } elseif (strlen($name) > 100) {
        $errors[] = 'Name must be 100 characters or fewer.';
    }

    if ($email === '') {
        $errors[] = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    } else {
        $checkStmt = $pdo->prepare('SELECT id FROM contacts WHERE email = :email AND id != :id LIMIT 1');
        $checkStmt->execute([':email' => $email, ':id' => $id]);
        if ($checkStmt->fetch()) {
            $errors[] = 'That email address is already in use by another contact.';
        }
    }

    if (!in_array($groupName, CONTACT_GROUPS, true)) {
        $groupName = 'General';
    }

    if (empty($errors)) {
        $updateStmt = $pdo->prepare(
            'UPDATE contacts
             SET name = :name, email = :email, phone = :phone, group_name = :group_name, notes = :notes
             WHERE id = :id'
        );
        $updateStmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':phone' => $phone !== '' ? $phone : null,
            ':group_name' => $groupName,
            ':notes' => $notes !== '' ? $notes : null,
            ':id' => $id,
        ]);
        setFlash('success', 'Contact updated successfully!');
        header('Location: index.php');
        exit;
    }
}

renderHeader('Edit Contact', 'Update contact details');
?>

<?php if ($dbConnectionError !== ''): ?>
    <div class="alert alert-error"><?= e($dbConnectionError) ?></div>
<?php elseif (!$contact): ?>
    <div class="alert alert-error">Contact not found.</div>
    <a href="index.php" class="btn btn-secondary">&larr; Back to Contacts</a>
<?php else: ?>
    <?php if (!empty($errors)): ?>
        <div class="alert alert-error" role="alert">
            <strong>Please fix the following errors:</strong>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form class="form-card" method="POST" action="edit.php?id=<?= (int) $id ?>" novalidate>
        <input type="hidden" name="id" value="<?= (int) $id ?>">

        <div class="form-group">
            <label for="name">Name <span class="required">*</span></label>
            <input type="text" id="name" name="name" value="<?= e($name) ?>" required>
        </div>

        <div class="form-group">
            <label for="email">Email <span class="required">*</span></label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>" required>
        </div>

        <div class="form-group">
            <label for="phone">Phone</label>
            <input type="text" id="phone" name="phone" value="<?= e($phone) ?>">
        </div>

        <div class="form-group">
            <label for="group_name">Group</label>
            <select id="group_name" name="group_name">
                <?php foreach (CONTACT_GROUPS as $g): ?>
                    <option value="<?= e($g) ?>" <?= $groupName === $g ? 'selected' : '' ?>><?= e($g) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="notes">Notes</label>
            <textarea id="notes" name="notes" rows="4"><?= e($notes) ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save Changes</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
<?php endif; ?>

<?php renderFooter(); ?>
