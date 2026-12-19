<?php $e = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); ?>

<?php if ($contact === null): ?>
    <div class="alert alert-error">Contact not found.</div>
    <a href="index.php?route=/" class="btn btn-secondary">&larr; Back to Contacts</a>
<?php else: ?>
    <?php if (!empty($errors)): ?>
        <div class="alert alert-error" role="alert">
            <strong>Please fix the following errors:</strong>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= $e((string) $error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form class="form-card" method="POST" action="index.php?route=/update" novalidate>
        <input type="hidden" name="id" value="<?= $e((string) ($form['id'] ?? $contact['id'])) ?>">

        <div class="form-group">
            <label for="name">Name <span class="required">*</span></label>
            <input type="text" id="name" name="name" value="<?= $e((string) ($form['name'] ?? '')) ?>" required>
        </div>

        <div class="form-group">
            <label for="email">Email <span class="required">*</span></label>
            <input type="email" id="email" name="email" value="<?= $e((string) ($form['email'] ?? '')) ?>" required>
        </div>

        <div class="form-group">
            <label for="phone">Phone</label>
            <input type="text" id="phone" name="phone" value="<?= $e((string) ($form['phone'] ?? '')) ?>">
        </div>

        <div class="form-group">
            <label for="group_name">Group</label>
            <select id="group_name" name="group_name">
                <?php foreach ($groups as $g): ?>
                    <option value="<?= $e((string) $g) ?>" <?= ($form['group_name'] ?? 'General') === $g ? 'selected' : '' ?>><?= $e((string) $g) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="notes">Notes</label>
            <textarea id="notes" name="notes" rows="4"><?= $e((string) ($form['notes'] ?? '')) ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save Changes</button>
            <a href="index.php?route=/" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
<?php endif; ?>
