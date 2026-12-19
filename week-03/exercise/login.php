<?php
session_start();
// Fixed classroom credentials for this local exercise only.
$validUser = 'admin';
$validPass = '123456';
$_SESSION['attempts'] ??= 0;
$notice = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['reset'])) {
        $_SESSION['attempts'] = 0;
        $notice = 'Attempts reset.';
        $success = true;
    } elseif ($_SESSION['attempts'] < 3) {
        if (($_POST['username'] ?? '') === $validUser && ($_POST['password'] ?? '') === $validPass) {
            $_SESSION['attempts'] = 0;
            $success = true;
            $notice = 'Login successful.';
        } else {
            $_SESSION['attempts']++;
            $notice = 'Incorrect login. Remaining attempts: ' . (3 - $_SESSION['attempts']);
        }
    }
}
$locked = $_SESSION['attempts'] >= 3;
if ($locked) {
    $notice = 'Account locked. No attempts remaining.';
}
$disabled = $locked ? 'disabled' : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Practice login | INS3064</title>
    <style>
        * { box-sizing: border-box; }
        body { margin:0; padding:4vh 14px; background:#f2f3ee; color:#192f39; font:16px/1.45 Arial,sans-serif; }
        main { max-width:650px; margin:auto; background:white; padding:clamp(18px,4vw,36px);
               border-radius:20px; box-shadow:0 10px 32px #18394010; border-top:6px solid #087266; }
        small { color:#09675b; letter-spacing:1.6px; font-weight:bold; }
        h1 { font: bold 32px Georgia,serif; margin:12px 0 6px; }
        h2 { font-size:18px; color:#09675b; }
        p { margin:4px 0 14px; }
        label, legend { display:block; font-weight:bold; margin-top:12px; }
        input, select, textarea, button { font:inherit; padding:9px 12px; border-radius:8px; }
        input, select, textarea { width:100%; border:1px solid #a7bab7; background:#fbfcfc; color:inherit; }
        input:focus, select:focus, textarea:focus { outline:2px solid #148177; }
        fieldset { border:0; margin:14px 0; padding:0; }
        legend { padding:0; }
        fieldset label { display:inline-block; margin:6px 12px 0 0; font-weight:normal; }
        input[type=radio], input[type=checkbox] { width:auto; accent-color:#09675b; }
        button { margin-top:16px; border:0; background:#09675b; color:white; cursor:pointer; font-weight:bold; }
        button:hover { background:#064d45; }
        button:disabled { opacity:.45; cursor:default; }
        .reset { background:#e6efed; color:#12493f; }
        .reset:hover { background:#d2e6df; }
        .error { color:#ab2034; font-size:15px; margin:4px 0; }
        .success { background:#e1f5e5; color:#155f34; padding:14px; border-radius:10px; margin-top:14px; }
        .pair { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
        dt { font-size:14px; color:#486067; margin-top:10px; }
        dd { margin:0; font-weight:bold; }
        main { overflow-wrap:anywhere; }
        @media(max-width:500px) { .pair { display:block; } }
    </style>
</head>
<body>
<main>
    <small>INS3064 · WEEK 03 · EXERCISE C</small>
    <h1>Practice login</h1>
    <p>Use the classroom account only. Three failed attempts lock this demo.</p>
    <?php if ($notice) { ?>
        <p role="status" class="<?= $success ? 'success' : 'error' ?>"><?= $notice ?></p>
    <?php } ?>
    <form method="post">
        <label for="username">Username</label>
        <input name="username" id="username" <?= $disabled ?>>
        <label for="password">Password</label>
        <input type="password" name="password" id="password" <?= $disabled ?>>
        <button <?= $disabled ?>>Log in</button>
        <button class="reset" name="reset" value="1">Reset Attempts</button>
    </form>
</main>
</body>
</html>
