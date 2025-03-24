<?php
    session_start();
    // unset($_SESSION['login']);
    include('../Action/connect/connect.php');
    if(isset($_GET['logout'])){
        unset($_SESSION['login']);
        header('location: ../index.php');
    }
    if(!isset($_SESSION['login'])|| $_SESSION['login']==false){
        header('location: ../index.php');
    }else{
        if(isset($_SESSION['email'])){
            $email=$_SESSION['email'];
            $ip=$_SERVER['REMOTE_ADDR'];
            $sql = "SELECT * FROM user WHERE uemail='$email'";
            $result=$con->query($sql);
            $col=$result->fetch_array();
            if($ip!=$col[5]){
                header('location: ../index.php');
            }
            $uid=$col[0];
            $utype=$col[4];
        }else{
            header('location: ../index.php');
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../CSS_JS_in_bootstrap/css/bootstrap.min.css">
    <script src="../CSS_JS_in_bootstrap/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="../CSS/style.css">
    <!-- <script src="../JS/jquery-3.6.1.min.js"></script> -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <title>ITCB News</title>
</head>
<body>
    <?php
        include "../Action/head.php";
        include "../Action/side_bar.php";
        include "../Action/main.php";
    ?>
    
</body>
<!-- <script type="module" src="../JS/index.js"></script> -->
 <?php
 include "../JS/indexJs.php";
 ?>
</html>