<?php
    session_start();
    include_once('../functions/function.php');
    //error_reporting(0);
    $dbConnect = dbLink();
    if ($dbConnect) {
        echo' <! -- Connection Established -->';
    }

    //showMem();

    $quirkName = $_POST['quirkName'];
    $quirkDesc = $_POST['quirkDesc'];
    $quirkUser = $_POST['quirkUser'];

   addpower($dbConnect, $quirkName, $quirkDesc, $quirkUser);
    echo '<br>';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/style.css"> 
    <script>
        function bounce () {
            window.location.href = 'dashboard.php';
        }
        </script>
</head>
<body onload="bounce()">
    <div class="banner"></div>
    <div class="content">
        <p><a href="dashboard.php">Go Back</a></p>
    </div>
    
</body>
</html>