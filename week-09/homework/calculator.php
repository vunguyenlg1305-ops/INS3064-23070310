<?php
// ============================================================================
// INS3064 - Session 09: Homework 09 - Robust Calculator
// Student: Nguyen Long Vu
// Student ID: 23070310
// Date: 2026-12-19
// Features: Custom exceptions, try/catch chain, error logging, sticky form,
//           color-coded alerts, and session-based calculation history.
// ============================================================================

error_reporting(E_ALL);
ini_set('display_errors', '0');

session_start();

// ----------------------------------------------------------------------------
// Custom Exception Classes
// ----------------------------------------------------------------------------
class DivisionByZeroException extends Exception {}
class InvalidOperatorException extends Exception {}
class InvalidInputException extends Exception {}

// ----------------------------------------------------------------------------
// Helper Functions
// ----------------------------------------------------------------------------
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function logCalculatorError(string $type, string $message, string $inputSummary): void
{
    $logFile = __DIR__ . '/calculator_errors.log';
    $timestamp = date('Y-m-d H:i:s');
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $cleanMessage = str_replace(["\r", "\n"], ' ', $message);
    $cleanInput = str_replace(["\r", "\n"], ' ', $inputSummary);
    $entry = "[{$timestamp}] {$type}: {$cleanMessage} | Input: \"{$cleanInput}\" | IP: {$ip}" . PHP_EOL;
    @file_put_contents($logFile, $entry, FILE_APPEND | LOCK_EX);
}

function formatResult(float|int $value, string $operator): string
{
    if (is_int($value)) {
        return (string) $value;
    }
    if ($operator === '/') {
        return number_format($value, 4, '.', '');
    }
    if (floor($value) === $value && abs($value) < 1e15) {
        return number_format($value, 0, '.', '');
    }
    return rtrim(rtrim(number_format($value, 4, '.', ''), '0'), '.');
}

// ----------------------------------------------------------------------------
// Initialize Session History & Form State
// ----------------------------------------------------------------------------
if (!isset($_SESSION['calc_history']) || !is_array($_SESSION['calc_history'])) {
    $_SESSION['calc_history'] = [];
}

$num1Raw = '';
$num2Raw = '';
$operator = '+';
$allowedOperators = ['+', '-', '*', '/', '%', '**'];

$resultDisplay = '';
$errorMessage = '';
$warningMessage = '';

// ----------------------------------------------------------------------------
// Handle POST Submissions
// ----------------------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['clear_history'])) {
        $_SESSION['calc_history'] = [];
        $warningMessage = 'Calculation history has been cleared.';
    } else {
        $num1Raw = trim((string) ($_POST['num1'] ?? ''));
        $num2Raw = trim((string) ($_POST['num2'] ?? ''));
        $operator = trim((string) ($_POST['operator'] ?? ''));
        $inputSummary = "{$num1Raw} {$operator} {$num2Raw}";

        try {
            // 1. Validate numeric inputs
            if ($num1Raw === '' || $num2Raw === '') {
                throw new InvalidInputException('Please enter both numbers before calculating.');
            }
            if (!is_numeric($num1Raw) || !is_numeric($num2Raw)) {
                throw new InvalidInputException('Both inputs must be valid numeric values (e.g., 10, -3.5).');
            }

            // 2. Validate operator
            if (!in_array($operator, $allowedOperators, true)) {
                throw new InvalidOperatorException("Unsupported operator '{$operator}'. Please choose +, -, *, /, %, or **.");
            }

            $a = (float) $num1Raw;
            $b = (float) $num2Raw;

            // 3. Perform calculation with edge-case checks
            switch ($operator) {
                case '+':
                    $result = $a + $b;
                    break;
                case '-':
                    $result = $a - $b;
                    break;
                case '*':
                    $result = $a * $b;
                    break;
                case '/':
                    if ($b == 0.0) {
                        throw new DivisionByZeroException('Cannot divide by zero. Please enter a non-zero second number.');
                    }
                    $result = $a / $b;
                    break;
                case '%':
                    if ($b == 0.0) {
                        throw new DivisionByZeroException('Cannot perform modulo by zero. Please enter a non-zero second number.');
                    }
                    $result = fmod($a, $b);
                    break;
                case '**':
                    $result = $a ** $b;
                    break;
                default:
                    throw new InvalidOperatorException("Unsupported operator '{$operator}'.");
            }

            // 4. Detect overflow or NaN
            if (is_infinite($result) || is_nan($result)) {
                throw new OverflowException('The calculation result exceeds PHP numeric limits (overflow or undefined value).');
            }

            $formatted = formatResult($result, $operator);
            $expression = "{$num1Raw} {$operator} {$num2Raw}";
            $resultDisplay = "{$expression} = {$formatted}";

            // 5. Save to session history
            $_SESSION['calc_history'][] = [
                'expression' => $expression,
                'result' => $formatted,
                'timestamp' => date('Y-m-d H:i:s'),
            ];
        } catch (InvalidInputException $e) {
            $warningMessage = $e->getMessage();
            logCalculatorError('InvalidInputException', $e->getMessage(), $inputSummary);
        } catch (InvalidOperatorException $e) {
            $errorMessage = $e->getMessage();
            logCalculatorError('InvalidOperatorException', $e->getMessage(), $inputSummary);
        } catch (DivisionByZeroException $e) {
            $errorMessage = $e->getMessage();
            logCalculatorError('DivisionByZeroException', $e->getMessage(), $inputSummary);
        } catch (OverflowException $e) {
            $errorMessage = $e->getMessage();
            logCalculatorError('OverflowException', $e->getMessage(), $inputSummary);
        } catch (Throwable $e) {
            $errorMessage = 'An unexpected error occurred while performing the calculation. Please check your inputs.';
            logCalculatorError($e::class, $e->getMessage(), $inputSummary);
        }
    }
}

$historyReversed = array_reverse($_SESSION['calc_history']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INS3064 Week 09 — Robust Calculator</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 32px 16px;
            color: #1e293b;
        }
        .wrapper {
            max-width: 680px;
            margin: 0 auto;
        }
        .card {
            background: #ffffff;
            border-radius: 12px;
            padding: 24px 28px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.08);
            margin-bottom: 20px;
        }
        h1 {
            margin: 0 0 6px;
            font-size: 1.55rem;
        }
        h2 {
            margin: 0 0 12px;
            font-size: 1.2rem;
        }
        .subtitle {
            margin: 0 0 20px;
            color: #64748b;
            font-size: 0.92rem;
        }
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 120px 1fr;
            gap: 12px;
            margin-bottom: 16px;
        }
        @media (max-width: 560px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }
        label {
            display: block;
            font-weight: 600;
            font-size: 0.88rem;
            margin-bottom: 5px;
        }
        input, select {
            width: 100%;
            box-sizing: border-box;
            padding: 10px 11px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 1rem;
        }
        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        button {
            padding: 10px 18px;
            border: none;
            border-radius: 7px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-primary {
            background: #2563eb;
            color: #ffffff;
            flex: 1;
        }
        .btn-primary:hover {
            background: #1d4ed8;
        }
        .btn-secondary {
            background: #e2e8f0;
            color: #334155;
        }
        .btn-secondary:hover {
            background: #cbd5e1;
        }
        .alert {
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 0.95rem;
        }
        .alert-success {
            background: #ecfdf5;
            border: 1px solid #6ee7b7;
            color: #065f46;
            font-weight: 600;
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
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.92rem;
        }
        th, td {
            text-align: left;
            padding: 9px 10px;
            border-bottom: 1px solid #e2e8f0;
        }
        th {
            background: #f8fafc;
            color: #475569;
            font-weight: 600;
        }
        .empty {
            color: #64748b;
            font-style: italic;
            margin: 0;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="card">
            <h1>Robust Calculator</h1>
            <p class="subtitle">INS3064 · Homework 09 · Nguyen Long Vu (23070310)</p>

            <?php if ($resultDisplay !== ''): ?>
                <div class="alert alert-success" role="status">Result: <?= e($resultDisplay) ?></div>
            <?php endif; ?>

            <?php if ($errorMessage !== ''): ?>
                <div class="alert alert-error" role="alert"><strong>Error:</strong> <?= e($errorMessage) ?></div>
            <?php endif; ?>

            <?php if ($warningMessage !== ''): ?>
                <div class="alert alert-warning" role="alert"><strong>Notice:</strong> <?= e($warningMessage) ?></div>
            <?php endif; ?>

            <form method="POST" action="calculator.php" novalidate>
                <div class="form-grid">
                    <div>
                        <label for="num1">First Number</label>
                        <input type="text" id="num1" name="num1" value="<?= e($num1Raw) ?>" placeholder="e.g., 10">
                    </div>
                    <div>
                        <label for="operator">Operator</label>
                        <select id="operator" name="operator">
                            <?php foreach ($allowedOperators as $op): ?>
                                <option value="<?= e($op) ?>" <?= $operator === $op ? 'selected' : '' ?>><?= e($op) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="num2">Second Number</label>
                        <input type="text" id="num2" name="num2" value="<?= e($num2Raw) ?>" placeholder="e.g., 3">
                    </div>
                </div>

                <div class="actions">
                    <button type="submit" name="calculate" value="1" class="btn-primary">Calculate</button>
                    <button type="submit" name="clear_history" value="1" class="btn-secondary">Clear History</button>
                </div>
            </form>
        </div>

        <div class="card">
            <h2>Calculation History (Session)</h2>
            <?php if (empty($historyReversed)): ?>
                <p class="empty">No calculations recorded yet in this session.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Expression</th>
                            <th>Result</th>
                            <th>Timestamp</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($historyReversed as $entry): ?>
                            <tr>
                                <td><?= e($entry['expression']) ?></td>
                                <td><strong><?= e($entry['result']) ?></strong></td>
                                <td><?= e($entry['timestamp']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
