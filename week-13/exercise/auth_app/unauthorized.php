<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
http_response_code(403);
$pageTitle = '403 Forbidden';
require __DIR__ . '/includes/header.php';
?>
<div class="alert alert-error">
    <h1>403 Forbidden</h1>
    <p>You do not have permission to access this page. Administrator privileges are required.</p>
</div>
<a class="btn btn-primary" href="dashboard.php">&larr; Back to Dashboard</a>
<?php require __DIR__ . '/includes/footer.php'; ?>
