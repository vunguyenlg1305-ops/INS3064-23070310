<?php
date_default_timezone_set("Asia/Ho_Chi_Minh");
$name = "Hoang Thi Yen Nhi";
// Sample age and hobbies for the demo.
$age = 20;
$hobbies = ["Reading", "Playing badminton", "Listening to music"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Personal Info</title>
    <style>
        body { background: #edf5f3; color: #153c40; font: 17px/1.6 Arial, sans-serif; }
        main { max-width: 460px; margin: 8vh auto; padding: 32px; background: white;
               border-radius: 18px; border-top: 6px solid #15786c; }
        h1, h2 { margin: 0; line-height: 1.25; }
        h2 { font-size: 20px; color: #15786c; }
        footer { border-top: 1px solid #cededb; padding-top: 16px; font-size: 15px; }
    </style>
</head>
<body>
    <main>
        <h1>My Personal Info</h1>
        <section>
            <p>Name: <strong><?php echo $name; ?></strong><br>
               Age: <?php echo $age; ?></p>
            <h2>My hobbies</h2>
            <ul>
                <?php foreach ($hobbies as $hobby) { ?>
                    <li><?php echo $hobby; ?></li>
                <?php } ?>
            </ul>
        </section>
        <footer>Vietnam time at page load<br>
            <?php echo date("d M Y, H:i:s"); ?>
        </footer>
    </main>
</body>
</html>
