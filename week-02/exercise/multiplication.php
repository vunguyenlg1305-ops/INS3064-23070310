<?php
// INS3064 | Week 02 | Hoang Thi Yen Nhi | 23070466
$max = 9;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Multiplication table</title>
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
        td { padding: 9px; }
        .gold { background: #ffedb9; color: #734408; font-weight: bold; }
    </style>
</head>
<body>
<main>
    <small>INS3064 &nbsp; / &nbsp; WEEK 02 &nbsp; / &nbsp; EXERCISE B</small>
    <h1>Multiplication table</h1>
    <p>Gold cells show multiples of 10 or perfect squares.</p>
    <div class="panel">
        <table>
            <thead>
                <tr>
                    <?php for ($col = 2; $col <= $max; $col++) { ?>
                        <th scope="col"><?= $col ?></th>
                    <?php } ?>
                </tr>
            </thead>
            <tbody>
            <?php for ($row = 1; $row <= 10; $row++) { ?>
                <tr>
                    <?php for ($col = 2; $col <= $max; $col++) {
                        $product = $row * $col;
                        // A perfect square has an integer square root.
                        $root = (int) sqrt($product);
                        $special = $product % 10 == 0 || $root * $root == $product;
                    ?>
                        <td class="<?= $special ? 'gold' : '' ?>">
                            <?= $row . ' × ' . $col . ' = ' . $product ?>
                        </td>
                    <?php } ?>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</main>
</body>
</html>
