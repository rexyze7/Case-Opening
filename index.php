<?php session_start(); ?>
<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <title>Dice Opening</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/x-icon" href="dice.png">
</head>
<body>

<div class="container menu">
    <h1>Dice Opening</h1>
    <form action="result.php" method="POST">
        <input type="text" name="ime1" placeholder="Player 1" required>
        <input type="text" name="ime2" placeholder="Player 2" required>
        <input type="text" name="ime3" placeholder="Player 3" required>

        <img src = "case.png" alt = "case">

        <button type="submit">OPEN</button>
    </form>
</div>

</body>
</html>