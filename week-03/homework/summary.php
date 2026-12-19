<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['restart'])) {
    session_unset();
    session_destroy();
    header('Location: register.php');
    exit;
}
if (!isset($_SESSION['profile'], $_SESSION['survey'])) {
    header('Location: register.php');
    exit;
}
$profile = $_SESSION['profile'];
$survey = $_SESSION['survey'];

// Display submitted text as text, never as markup.
function e($text) {
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Your summary | INS3064</title>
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
    <small>INS3064 · WEEK 03 · STEP 3 OF 3</small>
    <h1>Your summary</h1>
    <p>Review the information from both forms.</p>
    <div class="success">Thank you, <?= e($profile['name']) ?>!</div>
    <h2>Registration</h2>
    <dl>
        <dt>Full name</dt><dd><?= e($profile['name']) ?></dd>
        <dt>Email</dt><dd><?= e($profile['email']) ?></dd>
        <dt>Age</dt><dd><?= e($profile['age']) ?></dd>
        <dt>Gender</dt><dd><?= e($profile['gender']) ?></dd>
    </dl>
    <h2>Survey</h2>
    <dl>
        <dt>Favorite programming language</dt><dd><?= e($survey['language']) ?></dd>
        <dt>Experience level</dt><dd><?= e($survey['level']) ?></dd>
        <dt>Interests</dt><dd><?= e(implode(', ', $survey['interests'])) ?></dd>
    </dl>
    <form method="post">
        <button name="restart" value="1">Start Over</button>
    </form>
</main>
</body>
</html>
