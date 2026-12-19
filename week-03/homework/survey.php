<?php
session_start();
if (!isset($_SESSION['profile'])) {
    header('Location: register.php');
    exit;
}

// Read one text field and escape values only when printing HTML.
function field($key) {
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

function e($text) {
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$languages = ['PHP', 'JavaScript', 'Python', 'Java', 'C++', 'Other'];
$levels = ['Beginner', 'Intermediate', 'Advanced'];
$options = ['Web Development', 'Mobile Apps', 'Data Science', 'Cybersecurity', 'AI/ML'];
$language = field('language');
$level = field('level');
$interests = [];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!in_array($language, $languages, true)) {
        $errors['language'] = 'Choose a language.';
    }
    if (!in_array($level, $levels, true)) {
        $errors['level'] = 'Choose your experience level.';
    }
    // Retain only choices that exist in this survey.
    $selected = $_POST['interests'] ?? [];
    if (is_array($selected)) {
        foreach ($options as $option) {
            if (in_array($option, $selected, true)) {
                $interests[] = $option;
            }
        }
    }
    if (!$interests) {
        $errors['interests'] = 'Select at least one interest.';
    }
    if (!$errors) {
        $_SESSION['survey'] = ['language' => $language, 'level' => $level, 'interests' => $interests];
        header('Location: summary.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Programming survey | INS3064</title>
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
    <small>INS3064 · WEEK 03 · STEP 2 OF 3</small>
    <h1>Programming survey</h1>
    <p>Choose one language, your experience level and at least one interest.</p>
    <form method="post">
        <label for="language">Favorite programming language</label>
        <select name="language" id="language">
            <option value="">Choose a language</option>
            <?php foreach ($languages as $item) { ?>
                <option <?= $language === $item ? 'selected' : '' ?>><?= e($item) ?></option>
            <?php } ?>
        </select>
        <?php if (isset($errors['language'])) { ?>
            <p class="error" role="alert"><?= e($errors['language']) ?></p>
        <?php } ?>

        <fieldset>
            <legend>Experience level</legend>
            <?php foreach ($levels as $item) { ?>
                <label><input type="radio" name="level" value="<?= e($item) ?>"
                    <?= $level === $item ? 'checked' : '' ?>> <?= e($item) ?></label>
            <?php } ?>
            <?php if (isset($errors['level'])) { ?>
                <p class="error" role="alert"><?= e($errors['level']) ?></p>
            <?php } ?>
        </fieldset>
        <fieldset>
            <legend>Interests</legend>
            <?php foreach ($options as $item) { ?>
                <label><input type="checkbox" name="interests[]" value="<?= e($item) ?>"
                    <?= in_array($item, $interests, true) ? 'checked' : '' ?>> <?= e($item) ?></label>
            <?php } ?>
            <?php if (isset($errors['interests'])) { ?>
                <p class="error" role="alert"><?= e($errors['interests']) ?></p>
            <?php } ?>
        </fieldset>
        <button>View summary →</button>
    </form>
</main>
</body>
</html>
