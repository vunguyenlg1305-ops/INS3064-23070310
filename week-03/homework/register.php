<?php
session_start();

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
$age = field('age');
$gender = field('gender');
$genders = ['Male', 'Female', 'Other'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $confirm = $_POST['confirm'] ?? '';
    if ($name === '') {
        $errors['name'] = 'Enter your full name.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address.';
    }
    if (!preg_match('/.{6}/us', $password) || trim($password) === '') {
        $errors['password'] = 'Use at least 6 characters.';
    }
    if ($confirm === '' || $password !== $confirm) {
        $errors['confirm'] = 'Passwords must match.';
    }
    if (filter_var($age, FILTER_VALIDATE_INT) === false || $age < 10 || $age > 100) {
        $errors['age'] = 'Enter a whole number from 10 to 100.';
    }
    if (!in_array($gender, $genders, true)) {
        $errors['gender'] = 'Select a gender.';
    }

    // Keep only the profile. Never store or redisplay the passwords.
    if (!$errors) {
        $_SESSION['profile'] = ['name' => $name, 'email' => $email, 'age' => $age, 'gender' => $gender];
        unset($_SESSION['survey']);
        header('Location: survey.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registration | INS3064</title>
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
    <small>INS3064 · WEEK 03 · STEP 1 OF 3</small>
    <h1>Registration</h1>
    <p>Use fictional details and a demo password. All fields are required.</p>
    <!-- Allow invalid examples to reach PHP during the classroom demo. -->
    <form method="post" action="register.php" novalidate>
        <label for="name">Full name</label>
        <input id="name" name="name" type="text" value="<?= e($name) ?>" required>
        <?php if (isset($errors['name'])) { ?>
            <p class="error" role="alert"><?= e($errors['name']) ?></p>
        <?php } ?>
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="<?= e($email) ?>" required>
        <?php if (isset($errors['email'])) { ?>
            <p class="error" role="alert"><?= e($errors['email']) ?></p>
        <?php } ?>

        <div class="pair">
            <div>
        <label for="password">Password</label>
        <input id="password" name="password" type="password" required minlength="6" autocomplete="new-password">
        <?php if (isset($errors['password'])) { ?>
            <p class="error" role="alert"><?= e($errors['password']) ?></p>
        <?php } ?>

            </div>
            <div>
        <label for="confirm">Confirm password</label>
        <input id="confirm" name="confirm" type="password" required autocomplete="new-password">
        <?php if (isset($errors['confirm'])) { ?>
            <p class="error" role="alert"><?= e($errors['confirm']) ?></p>
        <?php } ?>

            </div>
        </div>
        <label for="age">Age</label>
        <input id="age" name="age" type="number" value="<?= e($age) ?>" min="10" max="100" required>
        <?php if (isset($errors['age'])) { ?>
            <p class="error" role="alert"><?= e($errors['age']) ?></p>
        <?php } ?>

        <fieldset>
            <legend>Gender</legend>
            <?php foreach ($genders as $item) { ?>
                <label><input type="radio" name="gender" value="<?= e($item) ?>"
                    <?= $gender === $item ? 'checked' : '' ?>> <?= e($item) ?></label>
            <?php } ?>
            <?php if (isset($errors['gender'])) { ?>
                <p class="error" role="alert"><?= e($errors['gender']) ?></p>
            <?php } ?>
        </fieldset>
        <button>Continue to survey →</button>
    </form>
</main>
</body>
</html>
