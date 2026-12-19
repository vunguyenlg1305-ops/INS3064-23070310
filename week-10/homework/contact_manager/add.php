<?php
// ============================================================================
// Contact Manager — Add Contact Page
// INS3064 · Homework 10 · Nguyen Long Vu (23070310)
// ============================================================================

declare(strict_types=1);
require_once __DIR__ . '/config.php';

$name = '';
$email = '';
$phone = '';
$groupName = 'General';
$notes = '';
$errors = [];

if ($pdo !== null && $_SERVER['REQUEST_METHOD'] === 'POST') {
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
        $checkStmt = $pdo->prepare('SELECT id FROM contacts WHERE email = :email LIMIT 1');
        $checkStmt->execute([':email' => $email]);
        if ($checkStmt->fetch()) {
            $errors[] = 'That email address is already in use by another contact.';
        }
    }

    if (!in_array($groupName, CONTACT_GROUPS, true)) {
        $groupName = 'General';
    }

    if (empty($errors)) {
        $insertStmt = $pdo->prepare(
            'INSERT INTO contacts (name, email, phone, group_name, notes)
             VALUES (:name, :email, :phone, :group_name, :notes)'
        );
        $insertStmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':phone' => $phone !== '' ? $phone : null,
            ':group_name' => $groupName,
            ':notes' => $notes !== '' ? $notes : null,
        ]);
        setFlash('success', 'Contact added successfully!');
        header('Location: index.php');
        exit;
    }
}

renderHeader('Add New Contact', 'Create a new entry in your contact manager');
?>

<?php if ($dbConnectionError !== ''): ?>
    <div class="alert alert-error"><?= e($dbConnectionError) ?></div>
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

    <form class="form-card" method="POST" action="add.php" novalidate>
        <div class="form-group">
            <label for="name">Name <span class="required">*</span></label>
            <input type="text" id="name" name="name" value="<?= e($name) ?>" placeholder="e.g., Nguyen Van A" required>
        </div>

        <div class="form-group">
            <label for="email">Email <span class="required">*</span></label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>" placeholder="e.g., name@vnu.edu.vn" required>
        </div>

        <div class="form-group">
            <label for="phone">Phone</label>
            <input type="text" id="phone" name="phone" value="<?= e($phone) ?>" placeholder="e.g., 0912345678">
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
            <textarea id="notes" name="notes" rows="4" placeholder="Optional notes about this contact..."><?= e($notes) ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save Contact</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
<?php endif; ?>

<?php renderFooter(); ?>
