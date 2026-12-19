<?php
// INS3064 | Week 02 | Hoang Thi Yen Nhi | 23070466
// Each student has an indexed list of test scores.
$students = [
    ['name' => 'An Nguyen', 'scores' => [60, 75, 70, 75]],
    ['name' => 'Mai Tran', 'scores' => [100, 100, 100, 100]],
    ['name' => 'Linh Le', 'scores' => [80, 80, 80, 80]],
    ['name' => 'Nam Dao', 'scores' => [0, 80, 80, 80]],
    ['name' => 'Ha Pham', 'scores' => [85, 95, 88, 92]],
    ['name' => 'Minh Ho', 'scores' => [0, 0, 0, 0]],
    ['name' => 'Vy Vo', 'scores' => [88, 85, 78, 90]]
];

function calculateAverage($scores) {
    $sum = 0;
    for ($i = 0; $i < count($scores); $i++) {
        $sum += $scores[$i];
    }
    return round($sum / count($scores), 1);
}

function assignGrade($average) {
    if ($average >= 90) {
        return 'A';
    } elseif ($average >= 80) {
        return 'B';
    } elseif ($average >= 70) {
        return 'C';
    } elseif ($average >= 60) {
        return 'D';
    } else {
        return 'F';
    }
}

// Calculate the statistics before assigning ranks.
$results = [];
foreach ($students as $student) {
    $scores = $student['scores'];
    $average = calculateAverage($scores);
    $student['average'] = $average;
    $student['highest'] = max($scores);
    $student['lowest'] = min($scores);
    $student['grade'] = assignGrade($average);
    $results[] = $student;
}

// Put the highest average first.
usort($results, function ($a, $b) {
    return $b['average'] <=> $a['average'];
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student grade calculator</title>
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
        td:nth-child(2), td:nth-child(3) { text-align: left; }
        span { display: inline-block; width: 34px; border-radius: 9px; padding: 3px; font-weight: bold; }
        .grade-A { background: #d6f7e5; color: #10613d; }
        .grade-B { background: #e1efff; color: #174d9b; }
        .grade-C { background: #eee4ff; color: #603390; }
        .grade-D { background: #ffefcc; color: #804203; }
        .grade-F { background: #ffe2e2; color: #aa1834; }
    </style>
</head>
<body>
<main>
    <small>INS3064 &nbsp; / &nbsp; WEEK 02 &nbsp; / &nbsp; HOMEWORK</small>
    <h1>Student grade calculator</h1>
    <p>Fictional class · Four tests per student · Ranked by average, highest first</p>
    <div class="panel">
        <table>
            <thead>
                <tr>
                    <th>Rank</th><th>Name</th><th>Scores</th><th>Average</th>
                    <th>Highest</th><th>Lowest</th><th>Grade</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($results as $index => $result) { ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= htmlspecialchars($result['name']) ?></td>
                    <td><?= implode(', ', $result['scores']) ?></td>
                    <td><strong><?= number_format($result['average'], 1) ?></strong></td>
                    <td><?= $result['highest'] ?></td>
                    <td><?= $result['lowest'] ?></td>
                    <td><span class="grade-<?= $result['grade'] ?>"><?= $result['grade'] ?></span></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</main>
</body>
</html>
