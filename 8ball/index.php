<?php
session_start();



    if(isset($_POST["txtQuestion"]))
    {
        $question = $_POST["txtQuestion"];
    } else{
        $question = "";
    }

    if(isset($_SESSION["PrevQuest"])){
        $PrevQuest = $_SESSION["PrevQuest"];
    }else{
        $PrevQuest = "";
    }

    if($question == ""){
        $answer = "Ask me a question";
    }elseif(substr($question, -1)!="?"){
        $answer = "Ask me a question with a question mark????????????????";
        }elseif($question==$PrevQuest){
        $answer = "Ask me a NEW question!";
    }else{
        $responses = array();
        $responses[0] = "Ask again later";
        $responses[1] = "Yes";
        $responses[2] = "No";
        $responses[3] = "It Appears to be so";
        $responses[4] = "Reply is hazy, please try again";
        $responses[5] = "Yes, definitely";
        $responses[6] = "What is it you really want to know?";
        $responses[7] = "Without a doubt";
        $responses[8] = "Most Likely";
        $responses[9] = "My sources say no";
        $responses[10] = "Concentrate and try again";
        $responses[11] = "Don't count on it";
        $responses[12] = "Very doubtful";
        $responses[13] = "Signs point to yes";
        $responses[14] = "Outlook not so good";



        $iResponse = mt_rand(0,14);

        $answer = $responses[$iResponse];
        $_SESSION["PrevQuest"] = $question;
    }

//  $aar = array("fName" => "Tyler", "lName" => "Hanson");



//  $aar[0] = "Bob";
//  $aar[1] = "Tyler";
//
//  echo $aar["fName"];
//
//  exit();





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
        <h1>The Magic 8 Ball</h1>
    <br />
    <div class="marque-container">
    <p class="marquee-text"><?=$answer?></p>
    </div>
    <br>
    <form method="post">
        <input type="text" name="txtQuestion" id="txtQuestion" value="<?=$question?>">
        <input type="submit" value="Ask the 8 Ball">
    </form>
</main>
<footer>
    <?php include '../includes/footer.php'; ?>
</footer>
</body>


</html>