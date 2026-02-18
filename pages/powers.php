<?php
    include_once('../functions/function.php');
    session_start();
    error_reporting(0);
    $dbConnect = dbLink();
    if($dbConnect) {
        echo '<!-- Connection Established -->';
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> My Hero Academia</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="header">
        <h1>Powers</1>

    </div>

    <div class="nav">
        <a href="../index.php">Home</a>
        <a href="dashboard.php">Dashboard   </a>
        <a href="powers.php">Powers  </a>
    </div>

    <br><h1>Powers and Descriptions</h1><hr>

    <div class="content">
        
        <div class="list">
        <?php
        listPowers($dbConnect);
    ?>
    
    </div>

    <div class="footer">
        My Hero Academia 2024
    </div>
    
</body>
</html>