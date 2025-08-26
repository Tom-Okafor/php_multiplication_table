<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multiplication Tables</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            list-style: none;
            font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        }

        body {
            padding: 2rem;
            padding-inline: min(5rem, 5vw);
        }

        h1 {
            font-size: clamp(20px, 3.5rem, 5vw);
            margin-bottom: 1rem;
            font-family: 'Courier New', Courier, monospace;
        }

        p {
            line-height: 130%;
            color: #333;
            margin-bottom: 1rem;
        }

        h1,
        h3 {
            text-transform: uppercase;

            color: #01053bff;

        }

        h3 {
            max-width: fit-content;
            font-size: 1rem;
            font-weight: 800;
        }

        .tables {
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem;
            justify-content: center;
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 2px solid #01053bff;
        }

        .single-table {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            border: 2px solid #aaa;
            padding: 10px 1rem;
            border-radius: 10px;
            gap: 0.7rem;
        }

        .single-table ol {
            display: flex;
            flex-direction: column;
            gap: 0.6rem;
            width: 100%;
        }

        .single-table ol li {
            width: 100%;
            padding-block: 10px;
            transition: all 200ms ease;
            &:hover {
                background-color: #aaaaaa55;
            }
        }

        .single-table ol li:not(li:last-child) {
            border-bottom: 1px solid #aaa;

        }
    </style>
</head>

<body>
    <h1>Mutliplication Table from 1 - 30</h1>
    <p>Find multiplication values of numbers 1 - 30 with values one to 20. That is 1 multiplied by 1 to 1 multiplied by 20
        up to 30 multiplied by one to 30 multiplied by 20.</p>
    <p>This is useful for mathematical calculations and for learning.</p>
    <p>Have fun!</p>
    <div class='tables'>
        <?php
        for ($i = 1; $i < 31; $i++) {
            ?>
        <div class="single-table">
            <h3>Multiplication Table for Number:
                <?php echo " $i";?>
            </h3>
            <ol>
                <?php for ($j = 1; $j < 21; $j++) {
                echo "<li>$i x $j = " .$i * $j . "</li>";
            }?>
            </ol>
        </div>

        <?php
        }
    ?>
    </div>
</body>

</html>