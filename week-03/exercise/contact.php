<?php
// Read one text field and escape values only when printing HTML.
function field($key) {
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

function e($text) {
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$name = field('name');
$email = field('email');
$phone = field('phone');
$message = field('message');
$errors = [];

// Count Unicode characters, including accented Vietnamese letters.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!preg_match('/.{2}/us', $name)) {
        $errors['name'] = 'Enter at least 2 characters.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address.';
    }
    if (!preg_match('/^[0-9]{10,11}$/D', $phone)) {
        $errors['phone'] = 'Enter 10 or 11 digits only.';
    }
    if (!preg_match('/.{10}/us', $message)) {
        $errors['message'] = 'Enter at least 10 characters.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact form | INS3064</title>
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
    <small>INS3064 · WEEK 03 · EXERCISE A</small>
    <h1>Contact form</h1>
    <p>Practice only. Use fictional details. No message is sent.</p>
    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$errors) { ?>
        <div class="success" role="status">
            <strong>Form submitted successfully</strong><br>
            <?= e($name) ?> · <?= e($email) ?> · <?= e($phone) ?><br>
            <?= nl2br(e($message)) ?>
        </div>
    <?php } ?>
    <form method="post" action="contact.php" novalidate>
        <label for="name">Full name</label>
        <input id="name" name="name" type="text" value="<?= e($name) ?>" required minlength="2">
        <?php if (isset($errors['name'])) { ?>
            <p class="error" role="alert"><?= e($errors['name']) ?></p>
        <?php } ?>
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="<?= e($email) ?>" required>
        <?php if (isset($errors['email'])) { ?>
            <p class="error" role="alert"><?= e($errors['email']) ?></p>
        <?php } ?>
        <label for="phone">Phone number</label>
        <input id="phone" name="phone" type="tel" value="<?= e($phone) ?>" required>
        <?php if (isset($errors['phone'])) { ?>
            <p class="error" role="alert"><?= e($errors['phone']) ?></p>
        <?php } ?>

        <label for="message">Message</label>
        <textarea id="message" name="message" rows="3" required minlength="10"><?= e($message) ?></textarea>
        <?php if (isset($errors['message'])) { ?>
            <p class="error" role="alert"><?= e($errors['message']) ?></p>
        <?php } ?>
        <button>Submit message</button>
    </form>
</main>
</body>
</html>
