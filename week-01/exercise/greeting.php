<?php
date_default_timezone_set("Asia/Ho_Chi_Minh");
$hour = (int) date("G");

// Choose a greeting and background for the current hour.
if ($hour >= 5 && $hour < 12) {
    $message = "Good Morning! ☀️";
    $background = "#ffe480";
} elseif ($hour >= 12 && $hour < 18) {
    $message = "Good Afternoon! 🌤️";
    $background = "#ffac60";
} elseif ($hour >= 18 && $hour < 22) {
    $message = "Good Evening! 🌅";
    $background = "#7952a6";
} else {
    $message = "Good Night! 🌙";
    $background = "#132a54";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Time-based Greeting</title>
    <style>
        body { margin: 0; min-height: 100vh; display: grid; place-items: center;
               background: <?php echo $background; ?>; font-family: Arial, sans-serif; }
        main { margin: 16px; padding: 36px; border-radius: 20px; text-align: center;
               color: #192b49; background: white; }
        h1 { font-size: clamp(26px, 5vw, 44px); margin: 12px 0 20px; }
        p { margin: 0; }
    </style>
</head>
<body>
    <main>
        <p>VIETNAM &middot; <?php echo date("d M Y"); ?></p>
        <h1><?php echo $message; ?></h1>
        <p>Current hour (0–23): <strong><?php echo $hour; ?></strong></p>
    </main>
</body>
</html>
