<?php
    include_once('../functions/function.php');
    session_start();
    error_reporting(0);
    $dbConnect = dbLink();
    if($dbConnect) {
        echo '<!-- Connection Established -->';

    }
    //showMem();
    if($_SESSION['id'] == NULL){
    $uname = $_POST['uname'];
    $pwd = $_POST['pwd'];

    $validate = validate($dbConnect, $uname, $pwd);
    } else{
        $validate = true;
    }    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="header">
        <?php
         if($validate){
        echo '<a href="../index.php?logout=logout">[ Logout ]</a><br>';
         }
        ?>
        <h1>Add Powers</1>
    </div>

    <div class="nav">
        <a href="../index.php">Home</a>
        <a href="dashboard.php">Dashboard   </a>
     
        <a href="powers.php">Powers  </a>
    </div>

    <div class="content2">
        <div class="info1">
            <div class="img">
                <img src="../images/mha.png" alt="user" style="width: 25vw;">
                <br>
            </div>

            <div class="form2">
            <?php
            if($validate){
                echo '
            <h2> Add powers </h2>
                    <form action="addpower.php" method="post">
                        <input type="text" name="quirkName" placeholder="Enter Quirk Name"><br><br>
                        <textarea name="quirkDesc" placeholder="Enter Description"></textarea><br><br>
                        <input type="text" name="quirkUser" placeholder="Enter User"><br><br>
                        <input type="submit" value="Add Power">
                    </form>
                    <br>
                    <br>
                    ';
            }
            ?>
            </div>  

            </div>

        
    </div>

    <div class="footer">
        One Piece 2024
            <div>
    
</body>
</html>