<?php
    function dbLink(){
        $dbHost = 'localhost';
        $dbUser = 'mri';
        $dbPass = 'password';
        $db = 'ictdbs507_41';

        $mysqli = new mysqli($dbHost, $dbUser, $dbPass, $db);

        if ($mysqli -> connect_errno) {
            echo 'Failed to connect to MYSQL: '.$mysqli -> connect_error;
        }

        return $mysqli;
    }

    function validate($dbConnect, $uname, $pwd) {
        $sql = "SELECT * FROM users";
        $result = mysqli_query($dbConnect, $sql);
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                if ($row['uname'] == $uname) {
                    if ($row['pwd'] == $pwd) {
                        $_SESSION['id'] = $row['id'];
                        return true;
                    }else{
                        return false;
                }
            }
        } 
        }
    }

    function addpower($dbConnect, $quirkName, $quirkDesc, $quirkUser) {
        $sql = "INSERT INTO quirks (id, quirkName, quirkDesc, quirkUser ) VALUES (NULL,'$quirkName', '$quirkDesc','$quirkUser')";
        if (mysqli_query($dbConnect,$sql)){
            echo 'Power Added';
        }  else {
        echo 'Error: '.$sql.'<br>'.$dbConnect->error;
        } 
    }

    function listPowers($dbConnect) {
        $sql = "SELECT * from quirks";
        $result = mysqli_query($dbConnect, $sql);
        if (mysqli_num_rows($result)) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo '<h2>'.$row['quirkName'].'</h2>'.'<br>';
                echo $row['quirkDesc'].'<br>';
                echo $row['quirkUser'].'<br>';
                echo '<hr><br>';
            }
        }
    } 

 function showMem(){
    echo '<pre>';
    echo 'Get Memory';
    print_r($_GET);
    echo 'Post memory';
    print_r($_POST);
    echo 'Session Memory';
    print_R($_SESSION);
    echo '</pre>';
 }   
        

