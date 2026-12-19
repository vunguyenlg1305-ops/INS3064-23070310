<?php
// ============================================================================
// Contact Manager — List, Search & Sort Page
// INS3064 · Homework 10 · Nguyen Long Vu (23070310)
// ============================================================================

declare(strict_types=1);
require_once __DIR__ . '/config.php';

$search = trim((string) (filter_input(INPUT_GET, 'q', FILTER_UNSAFE_RAW) ?? ''));
$sortParam = (string) (filter_input(INPUT_GET, 'sort', FILTER_UNSAFE_RAW) ?? 'name');
$dirParam = strtolower((string) (filter_input(INPUT_GET, 'dir', FILTER_UNSAFE_RAW) ?? 'asc'));

// Allowlist sortable columns to prevent SQL injection in ORDER BY
$allowedSorts = [
    'name' => 'name',
    'email' => 'email',
    'phone' => 'phone',
    'group_name' => 'group_name',
    'created_at' => 'created_at',
];

$sortColumn = $allowedSorts[$sortParam] ?? 'name';
$sortDir = $dirParam === 'desc' ? 'DESC' : 'ASC';
$nextDir = $sortDir === 'ASC' ? 'desc' : 'asc';

function sortLink(string $col, string $label, string $currentCol, string $currentDir, string $search): string
{
    $dir = ($currentCol === $col && $currentDir === 'ASC') ? 'desc' : 'asc';
    $arrow = '';
    if ($currentCol === $col) {
        $arrow = $currentDir === 'ASC' ? ' ▲' : ' ▼';
    }
    $query = http_build_query(['q' => $search, 'sort' => $col, 'dir' => $dir]);
    return '<a class="sort-link" href="index.php?' . e($query) . '">' . e($label) . $arrow . '</a>';
}

$contacts = [];
$totalContacts = 0;

if ($pdo !== null) {
    $where = '';
    $params = [];
    if ($search !== '') {
        $where = 'WHERE name LIKE :q1 OR email LIKE :q2';
        $like = '%' . $search . '%';
        $params[':q1'] = $like;
        $params[':q2'] = $like;
    }

    $stmt = $pdo->prepare(
        "SELECT id, name, email, phone, group_name, created_at
         FROM contacts
         {$where}
         ORDER BY {$sortColumn} {$sortDir}"
    );
    $stmt->execute($params);
    $contacts = $stmt->fetchAll();

    $countStmt = $pdo->prepare('SELECT COUNT(*) FROM contacts');
    $countStmt->execute();
    $totalContacts = (int) $countStmt->fetchColumn();
}

renderHeader('Contact Manager', 'Manage your personal & work contacts securely with PDO');
?>

<?php if ($dbConnectionError !== ''): ?>
    <div class="alert alert-error"><?= e($dbConnectionError) ?></div>
<?php else: ?>
    <section class="toolbar">
        <div class="stats">
            Total contacts: <strong><?= $totalContacts ?></strong>
            <?php if ($search !== ''): ?>
                &middot; Showing <strong><?= count($contacts) ?></strong> matching "<?= e($search) ?>"
            <?php endif; ?>
        </div>
        <form class="search-form" method="GET" action="index.php">
            <input type="text" name="q" value="<?= e($search) ?>" placeholder="Search by name or email...">
            <input type="hidden" name="sort" value="<?= e($sortColumn) ?>">
            <input type="hidden" name="dir" value="<?= e(strtolower($sortDir)) ?>">
            <button type="submit" class="btn btn-primary">Search</button>
            <?php if ($search !== ''): ?>
                <a href="index.php" class="btn btn-secondary">Clear</a>
            <?php endif; ?>
        </form>
    </section>

    <div class="table-wrapper">
        <?php if (empty($contacts)): ?>
            <p class="empty-state">No contacts found. <a href="add.php">Add your first contact</a>.</p>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th><?= sortLink('name', 'Name', $sortColumn, $sortDir, $search) ?></th>
                        <th><?= sortLink('email', 'Email', $sortColumn, $sortDir, $search) ?></th>
                        <th><?= sortLink('phone', 'Phone', $sortColumn, $sortDir, $search) ?></th>
                        <th><?= sortLink('group_name', 'Group', $sortColumn, $sortDir, $search) ?></th>
                        <th><?= sortLink('created_at', 'Created At', $sortColumn, $sortDir, $search) ?></th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($contacts as $contact): ?>
                        <tr>
                            <td><strong><?= e((string) $contact['name']) ?></strong></td>
                            <td><?= e((string) ($contact['email'] ?? '—')) ?></td>
                            <td><?= e((string) ($contact['phone'] ?? '—')) ?></td>
                            <td><span class="badge"><?= e((string) ($contact['group_name'] ?? 'General')) ?></span></td>
                            <td><?= e((string) $contact['created_at']) ?></td>
                            <td class="actions-cell">
                                <a class="btn btn-sm btn-edit" href="edit.php?id=<?= (int) $contact['id'] ?>">Edit</a>
                                <a class="btn btn-sm btn-danger" href="delete.php?id=<?= (int) $contact['id'] ?>">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php renderFooter(); ?>
