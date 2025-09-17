<?php
session_start();

function rollDice()
{
    return mt_rand(1, 6);
}
// initialize
$userDice = [];
$computerDice = [];
$userTotal = 0;
$computerTotal = 0;
$result = '';

if (isset($_POST['roll'])) {
    // Roll users 2 die
    $userDice[0] = rollDice();
    $userDice[1] = rollDice();
    $userTotal = $userDice[0] + $userDice[1];

    // roll computer 3 die
    $computerDice[0] = rollDice();
    $computerDice[1] = rollDice();
    $computerDice[2] = rollDice();
    $computerTotal = $computerDice[0] + $computerDice[1] + $computerDice[2];

    if ($userTotal > $computerTotal) {
        $result = "You won!";
    } elseif ($userTotal < $computerTotal) {
        $result = "Computer wins";
    } else {
        $result = "Tie!";
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tyler's Website</title>
    <link rel="stylesheet" type="text/css" href="/css/base.css">
</head>
<body>
<header>
    <?php include '../includes/header.php'; ?>
</header>
<nav>
    <?php include '../includes/nav.php'; ?>
</nav>
<main>
<h1>Dice Game | YOU VS COMPUTER |</h1>
    <form method="post">
        <button type="submit" name="roll">Roll the Dice</button>
    </form>
    <br>
    <div class="dice-container">
        <h2>Your score: <?php echo $userTotal; ?></h2>
        <div class="dice">
            <img class="dice-img" src="/images/dice/dice_<?php echo $userDice[0]; ?>.png" />
            <img class="dice-img" src="/images/dice/dice_<?php echo $userDice[1]; ?>.png" />
        </div>
    </div>

    <div class="dice-container">
        <h2>Computer's score: <?php echo $computerTotal; ?></h2>
        <div class="dice">
            <img class="dice-img" src="/images/dice/dice_<?php echo $computerDice[0]; ?>.png" />
            <img class="dice-img" src="/images/dice/dice_<?php echo $computerDice[1]; ?>.png" />
            <img class="dice-img" src="/images/dice/dice_<?php echo $computerDice[2]; ?>.png" />
        </div>
    </div>

    <h3 class="result">Result: <?php echo $result; ?></h3>
</main>
<footer>
    <?php include '../includes/footer.php'; ?>
</footer>
</body>
</html>
