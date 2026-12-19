<?php
$e = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');

$sortLink = static function (string $col, string $label) use ($sort, $dir, $search, $e): string {
    $nextDir = ($sort === $col && $dir === 'ASC') ? 'desc' : 'asc';
    $arrow = $sort === $col ? ($dir === 'ASC' ? ' ▲' : ' ▼') : '';
    $qs = http_build_query(['route' => '/', 'q' => $search, 'sort' => $col, 'dir' => $nextDir]);
    return '<a class="sort-link" href="index.php?' . $e($qs) . '">' . $e($label) . $arrow . '</a>';
};
?>

<section class="toolbar">
    <div class="stats">
        Total contacts: <strong><?= (int) $totalContacts ?></strong>
        <?php if ($search !== ''): ?>
            &middot; Showing <strong><?= count($contacts) ?></strong> matching "<?= $e($search) ?>"
        <?php endif; ?>
    </div>
    <form class="search-form" method="GET" action="index.php">
        <input type="hidden" name="route" value="/">
        <input type="text" name="q" value="<?= $e($search) ?>" placeholder="Search by name or email...">
        <input type="hidden" name="sort" value="<?= $e($sort) ?>">
        <input type="hidden" name="dir" value="<?= $e(strtolower($dir)) ?>">
        <button type="submit" class="btn btn-primary">Search</button>
        <?php if ($search !== ''): ?>
            <a href="index.php?route=/" class="btn btn-secondary">Clear</a>
        <?php endif; ?>
    </form>
</section>

<div class="table-wrapper">
    <?php if (empty($contacts)): ?>
        <p class="empty-state">No contacts found. <a href="index.php?route=/create">Add your first contact</a>.</p>
    <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th><?= $sortLink('name', 'Name') ?></th>
                    <th><?= $sortLink('email', 'Email') ?></th>
                    <th><?= $sortLink('phone', 'Phone') ?></th>
                    <th><?= $sortLink('group_name', 'Group') ?></th>
                    <th><?= $sortLink('created_at', 'Created At') ?></th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($contacts as $contact): ?>
                    <tr>
                        <td><strong><?= $e((string) $contact['name']) ?></strong></td>
                        <td><?= $e((string) ($contact['email'] ?? '—')) ?></td>
                        <td><?= $e((string) ($contact['phone'] ?? '—')) ?></td>
                        <td><span class="badge"><?= $e((string) ($contact['group_name'] ?? 'General')) ?></span></td>
                        <td><?= $e((string) $contact['created_at']) ?></td>
                        <td class="actions-cell">
                            <a class="btn btn-sm btn-edit" href="index.php?route=/edit&amp;id=<?= (int) $contact['id'] ?>">Edit</a>
                            <a class="btn btn-sm btn-danger" href="index.php?route=/delete&amp;id=<?= (int) $contact['id'] ?>">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
