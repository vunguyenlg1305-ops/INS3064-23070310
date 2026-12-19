<?php
// ============================================================================
// INS3064 - Session 09: Error Handling and Debugging (In-Class Exercise)
// Student: Nguyen Long Vu (23070310)
// Includes:
//   - Exercise A: Safe Form Processing with try-catch-finally (Required)
//   - Exercise B: Custom Exceptions & UserRegistrationController (Required)
//   - Exercise C: Reusable ErrorLogger writing to logs/app.log (Bonus)
// ============================================================================

error_reporting(E_ALL);
ini_set('display_errors', '0');

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// ============================================================================
// EXERCISE C: ERROR LOGGER CLASS (BONUS)
// ============================================================================
class ErrorLogger
{
    private string $logFile;

    public function __construct(string $logFile = __DIR__ . '/logs/app.log')
    {
        $this->logFile = $logFile;
        $dir = dirname($this->logFile);
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
    }

    public function info(string $message): void
    {
        $this->write('INFO', $message);
    }

    public function warning(string $message): void
    {
        $this->write('WARNING', $message);
    }

    public function error(string $message): void
    {
        $this->write('ERROR', $message);
    }

    private function write(string $level, string $message): void
    {
        $timestamp = date('Y-m-d H:i:s');
        $cleanMessage = str_replace(["\r", "\n"], ' ', $message);
        $entry = "[{$timestamp}] [{$level}] {$cleanMessage}" . PHP_EOL;
        @file_put_contents($this->logFile, $entry, FILE_APPEND | LOCK_EX);
    }

    /**
     * @return array<int, string>
     */
    public function getRecentLogs(int $limit = 5): array
    {
        if (!is_file($this->logFile)) {
            return [];
        }
        $lines = file($this->logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return [];
        }
        return array_slice($lines, -$limit);
    }
}

// ============================================================================
// EXERCISE B: CUSTOM EXCEPTIONS & CONTROLLER (REQUIRED)
// ============================================================================
class ValidationException extends Exception
{
    /** @var array<string, string> */
    private array $errors;

    /**
     * @param array<string, string> $errors
     */
    public function __construct(array $errors, string $message = 'Validation failed.', int $code = 422, ?Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
        $this->errors = $errors;
    }

    /**
     * @return array<string, string>
     */
    public function getErrors(): array
    {
        return $this->errors;
    }
}

class DatabaseException extends Exception
{
    private string $query;

    public function __construct(string $message, string $query = '', int $code = 500, ?Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
        $this->query = $query;
    }

    public function getQuery(): string
    {
        return $this->query;
    }
}

class UserRegistrationController
{
    /**
     * @param array<string, mixed> $data
     * @throws ValidationException
     */
    public function validate(array $data): void
    {
        $username = trim((string) ($data['b_username'] ?? ''));
        $email = trim((string) ($data['b_email'] ?? ''));
        $password = (string) ($data['b_password'] ?? '');
        $errors = [];

        if ($username === '') {
            $errors['username'] = 'Username is required.';
        } elseif (strlen($username) < 3) {
            $errors['username'] = 'Username must be at least 3 characters.';
        }

        if ($email === '') {
            $errors['email'] = 'Email is required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        }

        if ($password === '') {
            $errors['password'] = 'Password is required.';
        } elseif (strlen($password) < 8) {
            $errors['password'] = 'Password must be at least 8 characters.';
        }

        if (!empty($errors)) {
            throw new ValidationException($errors, 'Please correct the validation errors below.');
        }
    }

    /**
     * @param array<string, mixed> $data
     * @throws DatabaseException
     */
    public function saveToDatabase(array $data): void
    {
        $username = trim((string) ($data['b_username'] ?? ''));
        $email = trim((string) ($data['b_email'] ?? ''));
        $simulatedQuery = "INSERT INTO users (username, email) VALUES ('{$username}', '{$email}')";

        if (str_starts_with($username, 'db_error_')) {
            throw new DatabaseException(
                'Unable to persist user record due to a simulated database failure.',
                $simulatedQuery
            );
        }
    }

    /**
     * @param array<string, mixed> $data
     * @throws ValidationException
     * @throws DatabaseException
     */
    public function register(array $data): string
    {
        $this->validate($data);
        $this->saveToDatabase($data);
        $username = trim((string) ($data['b_username'] ?? ''));
        return "Controller registered user '{$username}' successfully.";
    }
}

// ============================================================================
// REQUEST HANDLING
// ============================================================================
$logger = new ErrorLogger(__DIR__ . '/logs/app.log');

// Exercise A state
$aUsername = '';
$aEmail = '';
$aMessage = '';
$aSuccess = false;
$aError = '';
$aFinallyLog = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_ex_a'])) {
    $aUsername = trim((string) ($_POST['username'] ?? ''));
    $aEmail = trim((string) ($_POST['email'] ?? ''));
    $aPassword = (string) ($_POST['password'] ?? '');
    $aConfirm = (string) ($_POST['confirm_password'] ?? '');

    $logger->info("Exercise A processing started for username: " . ($aUsername !== '' ? $aUsername : '(empty)'));

    try {
        if ($aUsername === '' || $aEmail === '' || $aPassword === '' || $aConfirm === '') {
            $logger->warning('Exercise A validation failed: empty required fields.');
            throw new Exception('All fields are required.');
        }
        if (!filter_var($aEmail, FILTER_VALIDATE_EMAIL)) {
            $logger->warning("Exercise A validation failed: invalid email '{$aEmail}'.");
            throw new Exception('Please enter a valid email address.');
        }
        if (strlen($aPassword) < 8) {
            $logger->warning("Exercise A validation failed: short password for '{$aUsername}'.");
            throw new Exception('Password must be at least 8 characters.');
        }
        if ($aPassword !== $aConfirm) {
            $logger->warning("Exercise A validation failed: mismatched passwords for '{$aUsername}'.");
            throw new Exception('Passwords do not match.');
        }
        if (strtolower($aUsername) === 'admin') {
            $logger->warning("Exercise A duplicate username rejected: '{$aUsername}'.");
            throw new Exception("Username 'admin' is already taken.");
        }
        if (str_starts_with($aUsername, 'error_')) {
            $logger->error("Exercise A simulated database save failure for '{$aUsername}'.");
            throw new Exception('Failed to save user to database.');
        }

        $aSuccess = true;
        $aMessage = "User '{$aUsername}' ({$aEmail}) registered successfully!";
        $logger->info("User registered: {$aUsername}");
    } catch (Exception $e) {
        $aError = $e->getMessage();
    } finally {
        $aFinallyLog = 'Processing attempt completed at ' . date('Y-m-d H:i:s');
    }
}

// Exercise B state
$bUsername = '';
$bEmail = '';
$bSuccess = '';
$bValidationErrors = [];
$bDatabaseError = '';
$bDatabaseQuery = '';
$bGenericError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_ex_b'])) {
    $bUsername = trim((string) ($_POST['b_username'] ?? ''));
    $bEmail = trim((string) ($_POST['b_email'] ?? ''));
    $controller = new UserRegistrationController();

    try {
        $bSuccess = $controller->register($_POST);
        $logger->info("Exercise B controller registered: {$bUsername}");
    } catch (ValidationException $e) {
        $bValidationErrors = $e->getErrors();
        $logger->warning("Exercise B ValidationException: " . implode('; ', $bValidationErrors));
    } catch (DatabaseException $e) {
        $bDatabaseError = $e->getMessage();
        $bDatabaseQuery = $e->getQuery();
        $logger->error("Exercise B DatabaseException: {$bDatabaseError} | Query: {$bDatabaseQuery}");
    } catch (Exception $e) {
        $bGenericError = 'An unexpected error occurred. Please try again.';
        $logger->error('Exercise B unexpected Exception: ' . $e->getMessage());
    }
}

$recentLogs = $logger->getRecentLogs(5);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INS3064 Week 09 — Error Handling & Debugging</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 28px 16px;
            color: #1e293b;
        }
        .container {
            max-width: 960px;
            margin: 0 auto;
        }
        h1 {
            margin: 0 0 6px;
            font-size: 1.6rem;
        }
        .subtitle {
            margin: 0 0 24px;
            color: #475569;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        .card {
            background: #ffffff;
            border-radius: 10px;
            padding: 20px 22px;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.07);
        }
        .card h2 {
            margin-top: 0;
            font-size: 1.15rem;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 8px;
        }
        .hint {
            font-size: 0.85rem;
            color: #64748b;
            margin-top: -4px;
            margin-bottom: 14px;
        }
        .field {
            margin-bottom: 12px;
        }
        label {
            display: block;
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 4px;
        }
        input {
            width: 100%;
            box-sizing: border-box;
            padding: 8px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 0.95rem;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
        }
        button:hover {
            background: #1d4ed8;
        }
        .alert {
            padding: 11px 14px;
            border-radius: 6px;
            margin-bottom: 12px;
            font-size: 0.92rem;
        }
        .alert-success {
            background: #ecfdf5;
            border: 1px solid #6ee7b7;
            color: #065f46;
        }
        .alert-error {
            background: #fef2f2;
            border: 1px solid #fca5a5;
            color: #991b1b;
        }
        .alert-warning {
            background: #fffbeb;
            border: 1px solid #fcd34d;
            color: #92400e;
        }
        .alert-info {
            background: #eff6ff;
            border: 1px solid #93c5fd;
            color: #1e40af;
            margin-top: 12px;
            margin-bottom: 0;
        }
        .log-entry {
            font-family: Consolas, monospace;
            font-size: 0.85rem;
            padding: 7px 10px;
            border-radius: 5px;
            margin-bottom: 6px;
            word-break: break-word;
        }
        .log-info {
            background: #eff6ff;
            border-left: 4px solid #3b82f6;
            color: #1e3a8a;
        }
        .log-warning {
            background: #fffbeb;
            border-left: 4px solid #f59e0b;
            color: #92400e;
        }
        .log-error {
            background: #fef2f2;
            border-left: 4px solid #ef4444;
            color: #991b1b;
        }
        code {
            background: rgba(15, 23, 42, 0.06);
            padding: 1px 5px;
            border-radius: 4px;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Week 09 — Error Handling &amp; Debugging</h1>
        <p class="subtitle">INS3064 · Nguyen Long Vu (23070310) · Exercises A, B &amp; C</p>

        <div class="grid">
            <!-- Exercise A -->
            <section class="card">
                <h2>Exercise A: Try-Catch-Finally Form</h2>
                <p class="hint">Try <code>admin</code> (duplicate) or <code>error_test</code> (DB save error).</p>

                <?php if ($aSuccess): ?>
                    <div class="alert alert-success"><?= e($aMessage) ?></div>
                <?php elseif ($aError !== ''): ?>
                    <div class="alert alert-error"><strong>Error:</strong> <?= e($aError) ?></div>
                <?php endif; ?>

                <form method="POST" action="" novalidate>
                    <div class="field">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" value="<?= e($aUsername) ?>" placeholder="e.g., nguyen_vu">
                    </div>
                    <div class="field">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="<?= e($aEmail) ?>" placeholder="e.g., vu@vnu.edu.vn">
                    </div>
                    <div class="field">
                        <label for="password">Password (min 8 chars)</label>
                        <input type="password" id="password" name="password">
                    </div>
                    <div class="field">
                        <label for="confirm_password">Confirm Password</label>
                        <input type="password" id="confirm_password" name="confirm_password">
                    </div>
                    <button type="submit" name="submit_ex_a" value="1">Register (Exercise A)</button>
                </form>

                <?php if ($aFinallyLog !== ''): ?>
                    <div class="alert alert-info"><strong>Finally log:</strong> <?= e($aFinallyLog) ?></div>
                <?php endif; ?>
            </section>

            <!-- Exercise B -->
            <section class="card">
                <h2>Exercise B: Custom Exceptions Controller</h2>
                <p class="hint">Try empty fields (<code>ValidationException</code>) or <code>db_error_test</code> (<code>DatabaseException</code>).</p>

                <?php if ($bSuccess !== ''): ?>
                    <div class="alert alert-success"><?= e($bSuccess) ?></div>
                <?php endif; ?>

                <?php if (!empty($bValidationErrors)): ?>
                    <div class="alert alert-warning">
                        <strong>ValidationException caught:</strong>
                        <ul style="margin: 6px 0 0 18px; padding: 0;">
                            <?php foreach ($bValidationErrors as $field => $msg): ?>
                                <li><strong><?= e($field) ?>:</strong> <?= e($msg) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if ($bDatabaseError !== ''): ?>
                    <div class="alert alert-error">
                        <strong>DatabaseException caught:</strong> <?= e($bDatabaseError) ?><br>
                        <small>Failed query: <code><?= e($bDatabaseQuery) ?></code></small>
                    </div>
                <?php endif; ?>

                <?php if ($bGenericError !== ''): ?>
                    <div class="alert alert-error"><?= e($bGenericError) ?></div>
                <?php endif; ?>

                <form method="POST" action="" novalidate>
                    <div class="field">
                        <label for="b_username">Username</label>
                        <input type="text" id="b_username" name="b_username" value="<?= e($bUsername) ?>" placeholder="e.g., long_vu">
                    </div>
                    <div class="field">
                        <label for="b_email">Email</label>
                        <input type="email" id="b_email" name="b_email" value="<?= e($bEmail) ?>" placeholder="e.g., vu@vnu.edu.vn">
                    </div>
                    <div class="field">
                        <label for="b_password">Password (min 8 chars)</label>
                        <input type="password" id="b_password" name="b_password">
                    </div>
                    <button type="submit" name="submit_ex_b" value="1">Register (Exercise B)</button>
                </form>
            </section>
        </div>

        <!-- Exercise C -->
        <section class="card">
            <h2>Exercise C: Recent Error Logs (last 5 entries from <code>logs/app.log</code>)</h2>
            <?php if (empty($recentLogs)): ?>
                <p class="hint" style="margin: 0;">No log entries yet. Submit Exercise A or Exercise B above to generate logs.</p>
            <?php else: ?>
                <?php foreach (array_reverse($recentLogs) as $line): ?>
                    <?php
                    $cls = 'log-info';
                    if (str_contains($line, '[ERROR]')) {
                        $cls = 'log-error';
                    } elseif (str_contains($line, '[WARNING]')) {
                        $cls = 'log-warning';
                    }
                    ?>
                    <div class="log-entry <?= $cls ?>"><?= e($line) ?></div>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
    </div>
</body>
</html>
