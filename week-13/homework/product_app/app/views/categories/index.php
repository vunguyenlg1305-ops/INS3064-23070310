<?php $e = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); ?>

<div class="page-head">
    <div>
        <h1>Categories</h1>
        <p class="muted">Total categories: <strong><?= count($categories) ?></strong></p>
    </div>
    <a class="btn btn-primary" href="index.php?route=/categories/create">+ Add Category</a>
</div>

<div class="table-wrap">
    <?php if (empty($categories)): ?>
        <p class="muted">No categories yet. <a href="index.php?route=/categories/create">Create one</a>.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Products</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $cat): ?>
                    <tr>
                        <td><?= (int) $cat['id'] ?></td>
                        <td><strong><?= $e((string) $cat['name']) ?></strong></td>
                        <td><?= $e((string) ($cat['description'] ?? '—')) ?></td>
                        <td><span class="badge"><?= (int) $cat['product_count'] ?></span></td>
                        <td><?= $e((string) $cat['created_at']) ?></td>
                        <td class="actions">
                            <a class="btn btn-sm btn-edit" href="index.php?route=/categories/edit&amp;id=<?= (int) $cat['id'] ?>">Edit</a>
                            <a class="btn btn-sm btn-danger" href="index.php?route=/categories/delete&amp;id=<?= (int) $cat['id'] ?>">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
