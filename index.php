<?php
    include_once('functions/function.php');
    session_start();
    error_reporting(0);
    $dbConnect = dbLink();
    if($dbConnect) {
        echo '<!-- Connection Established -->';
    }

    if ($_GET['logout'] == "logout"){ 
        session_unset();
        session_destroy();
        session_regenerate_id();
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> My Hero Academia</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="header">
        <h1>Home</1>

    </div>

    <div class="nav">
        <a href="index.php">Home</a>
        <a href="pages/dashboard.php">Dashboard   </a>
        <a href="pages/powers.php">Powers</a>
    </div>

    <div class="login">
    <p>Login here</p>
    <form action="pages/dashboard.php" method="post">
        <input type="text" name="uname" placeholder="Enter Username">
        <input type="password" name="pwd" placeholder="Enter Password">
        <input type="submit" name="submit" value="Login">
    </form>
    <hr>
    </div>

    <div class="content">
        

        <div class="info1">
            <div class="img">
                <img src="images/Nohero.png" alt="no-hero-academia" style="width: 20vw;">
                <br>
            </div>

            <div class="intro">
                <p>My Hero Academia (Japanese: 僕のヒーローアカデミア, Hepburn: Boku no Hīrō Akademia) is a Japanese manga series written and illustrated by Kōhei Horikoshi. It was serialized in Shueisha's shōnen manga magazine Weekly Shōnen Jump from July 2014 to August 2024, with its chapters collected in 41 tankōbon volumes as of August 2024. Set in a world where superpowers (called "Quirks") have become commonplace, the story follows Izuku Midoriya, a boy who was born without a Quirk but still dreams of becoming a superhero himself. He is scouted by the world's greatest hero, All Might, who bestows his Quirk to Midoriya after recognizing his potential, and helps to enroll him in a prestigious high school for superheroes in training.</p>
            </div>
            
        </div>
        <hr>



    </div>

    <div class="footer">
        My Hero Academia 2024
            <div>
    
</body>
</html>