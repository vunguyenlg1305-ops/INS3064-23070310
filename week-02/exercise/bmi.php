<?php
// INS3064 | Week 02 | Hoang Thi Yen Nhi | 23070466
// Each pair contains a height in meters and a weight in kilograms.
$cases = [[1.70, 51], [1.65, 60], [1.80, 81], [1.60, 80]];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BMI calculator</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #eef3f6; color: #18354b; font: 16px/1.5 Arial, sans-serif; }
        main { max-width: 1080px; margin: 5vh auto; padding: 20px; }
        small { color: #08665e; font-weight: bold; letter-spacing: 2px; }
        h1 { margin: 10px 0; font-size: clamp(28px, 5vw, 42px); line-height: 1.15; }
        p { margin: 12px 0 24px; }
        .panel { overflow: auto; background: white; border-radius: 16px; box-shadow: 0 6px 24px #18354b0d; }
        table { border-collapse: collapse; width: 100%; white-space: nowrap; }
        th, td { padding: 12px; text-align: center; border: 1px solid #dfe7ec; }
        th { background: #18354b; color: white; }
        tbody tr:nth-child(even) { background: #f4f8fa; }
        td:last-child { color: #08665e; font-weight: bold; }
    </style>
</head>
<body>
<main>
    <small>INS3064 &nbsp; / &nbsp; WEEK 02 &nbsp; / &nbsp; EXERCISE A</small>
    <h1>BMI calculator</h1>
    <p>Four fictional adult examples using the categories supplied in the exercise.</p>
    <div class="panel">
        <table>
            <thead>
                <tr><th>Height (m)</th><th>Weight (kg)</th><th>BMI</th><th>Category</th></tr>
            </thead>
            <tbody>
            <?php foreach ($cases as [$height, $weight]) {
                $bmi = $weight / ($height * $height);
                $bmi = round($bmi, 2);

                // Test upper limits in ascending order.
                if ($bmi < 18.5) {
                    $category = 'Underweight';
                } elseif ($bmi < 25) {
                    $category = 'Normal weight';
                } elseif ($bmi < 30) {
                    $category = 'Overweight';
                } else {
                    $category = 'Obese';
                }
            ?>
                <tr>
                    <td><?= number_format($height, 2) ?></td>
                    <td><?= $weight ?></td>
                    <td><strong><?= number_format($bmi, 2) ?></strong></td>
                    <td><?= $category ?></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</main>
</body>
</html>
