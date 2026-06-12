<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>While Loop</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <form action="" method="GET">
        <label>เลขแม่สูตรคูณ</label><br>
        <input type="number" name="num" required>

        <input type="submit" value="คำนวณ">
    </form>

    <?php
        if(isset($_GET['num']) && is_numeric($_GET['num'])){
            $num = $_GET['num'];
            $i = 1;

            while($i <= 12){
                echo "$num x $i = " . ($num * $i) . "<br>";
                $i++;
            }
        }
    ?>

</body>
</html>