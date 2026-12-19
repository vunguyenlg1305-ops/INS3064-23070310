<?php $e = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); ?>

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

<form class="form-card" method="POST" action="index.php?route=/store" novalidate>
    <div class="form-group">
        <label for="name">Name <span class="required">*</span></label>
        <input type="text" id="name" name="name" value="<?= $e((string) ($form['name'] ?? '')) ?>" placeholder="e.g., Nguyen Van A" required>
    </div>

    <div class="form-group">
        <label for="email">Email <span class="required">*</span></label>
        <input type="email" id="email" name="email" value="<?= $e((string) ($form['email'] ?? '')) ?>" placeholder="e.g., name@vnu.edu.vn" required>
    </div>

    <div class="form-group">
        <label for="phone">Phone</label>
        <input type="text" id="phone" name="phone" value="<?= $e((string) ($form['phone'] ?? '')) ?>" placeholder="e.g., 0912345678">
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
        <textarea id="notes" name="notes" rows="4" placeholder="Optional notes..."><?= $e((string) ($form['notes'] ?? '')) ?></textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Save Contact</button>
        <a href="index.php?route=/" class="btn btn-secondary">Cancel</a>
    </div>
</form>
