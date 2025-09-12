<?php
//My variables
$secPerMin = 60;
$secPerHour = 60 * $secPerMin;
$secPerDay = 24 * $secPerHour;
$secPerYear = 365 * $secPerDay;

// current time
$now = time();

// end of semester time DEC 20 2025
$EndOfSemester = mktime(23, 59, 0, 12, 20, 2025);

//Total number of seconds between now and end of semester
$seconds = $EndOfSemester - $now;

// # of years
$years = floor($seconds / $secPerYear);
$seconds = $seconds - ($years * $secPerYear);

// # of days
$days = floor($seconds / $secPerDay);
$seconds = $seconds - ($days * $secPerDay);

// # of hours
$hours = floor($seconds / $secPerHour);
$seconds = $seconds - ($hours * $secPerHour);

// # of minutes
$minutes = floor($seconds / $secPerMin);
$seconds = $seconds - ($minutes * $secPerMin);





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
<h1>Countdown to End of Semester</h1>
    <h3>Years <?=$years?> | Days <?=$days?> | Hours <?=$hours?> | Minutes <?=$minutes?> | Seconds <?=$seconds?></h3>
</main>
<footer>
    <?php include '../includes/footer.php'; ?>
</footer>
</body>


</html>