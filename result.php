<?php
session_start();

$_SESSION["players"] = [];

for ($i = 1; $i <= 3; $i++) {
    $kocke = [rand(1, 6), rand(1, 6), rand(1, 6)];

    $_SESSION["players"][] = [
        "ime" => $_POST["ime$i"],
        "kocke" => $kocke,
        "vsota" => array_sum($kocke)
    ];
}

$players = $_SESSION["players"];
$max = max(array_column($players, "vsota"));

//It creates HTML for one dice box. This function returns HTML code as a string.
function dice($num) {
    return "<div class='big-dice number-$num'>$num</div>";
}
//This allows CSS styling based on the number. So different dice numbers get different colors.
?>

<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <title>Rezultati</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>CASE OPENING</h1>

    <div class="pointer"></div>

    <div class="case-window">
        <div class="case-track">
            <?php for ($i = 0; $i < 35; $i++): ?>
                <div class="case-item"><?= rand(1, 6) ?></div>
            <?php endfor; ?>
        </div>
    </div>

    <h2>Results : </h2>

    <div class="players">
        <?php foreach ($players as $p): ?> <!-- Loops through every player. Each player is temporarily stored in $p.-->
            <div class="player-card">
                <h2><?= htmlspecialchars($p["ime"]) ?></h2> <!-- prevents users from entering dangerous HTML or JavaScript into the form. -->

                <div class="dice-row">
                    <?php foreach ($p["kocke"] as $k): ?>
                        <?= dice($k) ?>
                    <?php endforeach; ?>
                </div>

                <h3>Total: <?= $p["vsota"] ?></h3>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="winner">
        🏆 Winner:
        <?php
        foreach ($players as $p) {
            if ($p["vsota"] == $max) {
                echo "<span>" . htmlspecialchars($p["ime"]) . "</span> ";
            }
        }
        ?>
    </div>

    <p class="redirect">Back to start in <span id="time">10</span> seconds...</p>

</div>

<script>
let time = 10;
let timer = document.getElementById("time");

setInterval(() => {
    time--;
    timer.innerText = time;

    if (time <= 0) {
        window.location.href = "index.php";
    }
}, 1000);
</script>

</body>
</html>