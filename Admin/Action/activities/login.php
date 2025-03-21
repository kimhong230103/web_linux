<?php
    session_start();
    date_default_timezone_set('Asia/Phnom_Penh');
    include('../connect/connect.php');
    $email=$_POST['email'];
    $email = $con->real_escape_string($email);
    $pass=$_POST['pass'];
    $pass = $con->real_escape_string($pass);
    $pass=md5($pass);
    
    $uip=$_SERVER['REMOTE_ADDR'];
    $timeLogin=date('h:i:sa');

    $res['dpl']=false;
    $_SESSION['login']=false;
    $sql = "SELECT * FROM user WHERE uemail='$email'";
    $result1=$con->query($sql);
    if($result1->num_rows!=0){
        $sql = "SELECT * FROM user WHERE uemail='$email'";
        $result=$con->query($sql);
        $col=$result->fetch_array();
        $getpass=$col[3];
        if(password_verify($pass,$getpass)){
            $res['dpl']=true;
            $sql = "UPDATE user SET uip='$uip',timelogin='$timeLogin' WHERE uemail='$email'";
            $con->query($sql);
            $_SESSION['login']=true;
            $_SESSION['email']=$email;
            $col1=$result1->fetch_array();
            $_SESSION['username']=$col[1];
            $_SESSION['role']=$col[4];
        }
    }
    echo json_encode($res);
?>