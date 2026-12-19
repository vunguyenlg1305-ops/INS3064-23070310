<?php
// INS3064 - Session 08: Midterm Review Exercise A (PHP Registration Form)
// Student: Nguyen Long Vu (23070310)

$name = '';
$email = '';
$age = '';
$gender = '';
$errors = [];
$submitted = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $age = trim($_POST['age'] ?? '');
    $gender = trim($_POST['gender'] ?? '');

    // Name: required, 2-50 characters, letters and spaces only
    if ($name === '') {
        $errors[] = 'Name is required.';
    } elseif (strlen($name) < 2 || strlen($name) > 50) {
        $errors[] = 'Name must be between 2 and 50 characters.';
    } elseif (!preg_match('/^[a-zA-Z\s]+$/', $name)) {
        $errors[] = 'Name must contain letters and spaces only.';
    }

    // Email: required, valid email format
    if ($email === '') {
        $errors[] = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    // Age: required, integer between 18 and 100
    if ($age === '') {
        $errors[] = 'Age is required.';
    } elseif (!ctype_digit($age)) {
        $errors[] = 'Age must be a number.';
    } else {
        $ageInt = (int) $age;
        if ($ageInt < 18 || $ageInt > 100) {
            $errors[] = 'Age must be between 18 and 100.';
        }
    }

    // Gender: required, one of male, female, other
    $allowedGenders = ['male', 'female', 'other'];
    if ($gender === '') {
        $errors[] = 'Gender is required.';
    } elseif (!in_array($gender, $allowedGenders, true)) {
        $errors[] = 'Please select a valid gender option.';
    }

    if (empty($errors)) {
        $submitted = true;
    }
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INS3064 Week 08 — Registration Form Review</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 32px 16px;
            color: #1f2937;
        }
        .card {
            max-width: 480px;
            margin: 0 auto;
            background: #ffffff;
            padding: 24px 28px;
            border-radius: 10px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
        }
        h1 {
            margin-top: 0;
            font-size: 1.4rem;
        }
        .field {
            margin-bottom: 14px;
        }
        label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
        }
        input[type="text"],
        input[type="email"],
        select {
            width: 100%;
            box-sizing: border-box;
            padding: 9px 11px;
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
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
        }
        button:hover {
            background: #1d4ed8;
        }
        .errors {
            background: #fef2f2;
            border: 1px solid #fca5a5;
            color: #991b1b;
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 16px;
        }
        .errors ul {
            margin: 6px 0 0 18px;
            padding: 0;
        }
        .success {
            background: #ecfdf5;
            border: 1px solid #6ee7b7;
            color: #065f46;
            padding: 14px 16px;
            border-radius: 6px;
            margin-bottom: 16px;
        }
        .success p {
            margin: 4px 0;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Registration Form (Midterm Review)</h1>

        <?php if (!empty($errors)): ?>
            <div class="errors" role="alert">
                <strong>Please fix the following errors:</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ($submitted): ?>
            <div class="success" role="status">
                <strong>Registration successful!</strong>
                <p><strong>Name:</strong> <?= e($name) ?></p>
                <p><strong>Email:</strong> <?= e($email) ?></p>
                <p><strong>Age:</strong> <?= e($age) ?></p>
                <p><strong>Gender:</strong> <?= e(ucfirst($gender)) ?></p>
            </div>
        <?php endif; ?>

        <form method="POST" action="" novalidate>
            <div class="field">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" value="<?= e($name) ?>" placeholder="e.g., Nguyen Long Vu">
            </div>

            <div class="field">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="<?= e($email) ?>" placeholder="e.g., name@vnu.edu.vn">
            </div>

            <div class="field">
                <label for="age">Age</label>
                <input type="text" id="age" name="age" value="<?= e($age) ?>" placeholder="18 - 100">
            </div>

            <div class="field">
                <label for="gender">Gender</label>
                <select id="gender" name="gender">
                    <option value="">-- Select gender --</option>
                    <option value="male" <?= $gender === 'male' ? 'selected' : '' ?>>Male</option>
                    <option value="female" <?= $gender === 'female' ? 'selected' : '' ?>>Female</option>
                    <option value="other" <?= $gender === 'other' ? 'selected' : '' ?>>Other</option>
                </select>
            </div>

            <button type="submit" name="register" value="1">Register</button>
        </form>
    </div>
</body>
</html>
