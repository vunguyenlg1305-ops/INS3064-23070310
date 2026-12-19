<?php
$e = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
?>
<tr data-product-id="<?= (int) $p['id'] ?>">
    <td><?= (int) $p['id'] ?></td>
    <td>
        <div class="prod-cell">
            <?php if (!empty($p['image'])): ?>
                <img class="thumb" src="uploads/<?= $e((string) $p['image']) ?>" alt="<?= $e((string) $p['name']) ?>">
            <?php else: ?>
                <span class="thumb-placeholder">No img</span>
            <?php endif; ?>
            <a href="index.php?route=/products/show&amp;id=<?= (int) $p['id'] ?>"><strong><?= $e((string) $p['name']) ?></strong></a>
        </div>
    </td>
    <td><span class="badge"><?= $e((string) ($p['category_name'] ?? 'Uncategorized')) ?></span></td>
    <td>$<?= $e(number_format((float) $p['price'], 2)) ?></td>
    <td><?= $e((string) $p['updated_at']) ?></td>
    <td class="actions">
        <a class="btn btn-sm btn-secondary" href="index.php?route=/products/show&amp;id=<?= (int) $p['id'] ?>">View</a>
        <a class="btn btn-sm btn-edit" href="index.php?route=/products/edit&amp;id=<?= (int) $p['id'] ?>">Edit</a>
        <button type="button" class="btn btn-sm btn-danger btn-ajax-delete" data-id="<?= (int) $p['id'] ?>" data-name="<?= $e((string) $p['name']) ?>">Delete</button>
    </td>
</tr>
