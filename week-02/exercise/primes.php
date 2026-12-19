<?php
// INS3064 | Week 02 | Hoang Thi Yen Nhi | 23070466
function isPrime($n) {
    if ($n < 2) {
        return false;
    }
    // Every composite number has a factor no larger than its square root.
    for ($i = 2; $i <= sqrt($n); $i++) {
        if ($n % $i == 0) {
            return false;
        }
    }
    return true;
}

$primes = [];
for ($n = 1; $n <= 100; $n++) {
    if (isPrime($n)) {
        $primes[] = $n;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Prime numbers from 1 to 100</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #eef3f6; color: #18354b; font: 16px/1.5 Arial, sans-serif; }
        main { max-width: 1080px; margin: 5vh auto; padding: 20px; }
        small { color: #08665e; font-weight: bold; letter-spacing: 2px; }
        h1 { margin: 10px 0; font-size: clamp(28px, 5vw, 42px); line-height: 1.15; }
        p { margin: 12px 0 24px; }
        .panel { overflow: auto; background: white; border-radius: 16px; box-shadow: 0 6px 24px #18354b0d; }
        main { max-width: 740px; }
        .panel { display: grid; grid-template-columns: repeat(5, 1fr); gap: 6px; padding: 10px; }
        span { background: #eef5f8; text-align: center; padding: 14px 0; font-size: 22px; border-radius: 8px; }
        .twin { background: #ffeded; color: #b7192a; font-weight: bold; }
    </style>
</head>
<body>
<main>
    <small>INS3064 &nbsp; / &nbsp; WEEK 02 &nbsp; / &nbsp; EXERCISE C</small>
    <h1>Prime numbers from 1 to 100</h1>
    <p><strong><?= count($primes) ?> primes</strong> · Red numbers belong to a pair of primes that differ by two.</p>
    <div class="panel">
        <?php foreach ($primes as $prime) {
            $twin = in_array($prime - 2, $primes) || in_array($prime + 2, $primes);
        ?>
            <span class="<?= $twin ? 'twin' : '' ?>"><?= $prime ?></span>
        <?php } ?>
    </div>
</main>
</body>
</html>
