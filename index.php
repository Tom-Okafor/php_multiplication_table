<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multiplication Tables</title>
</head>

<body>
    <h1>Mutliplication Table from 1 - 30</h1>
    <p>Find multiplication values of numbers 1 - 30 with values one to 20. That is 1 multiplied 1 to 1 multiplied by 20
        up to 30 multiplied by one to 30 multiplied by 20.</p>
    <p>This is useful for mathematical calculations and for learning.</p>
    <p>Have fun!</p>

    <?php
        for ($i = 1; $i < 31; $i++) {
            ?>
    <h3>Multiplication Table for Number:
        <?php $i;?>
    </h3>
    <?php
        }
    ?>
</body>

</html>