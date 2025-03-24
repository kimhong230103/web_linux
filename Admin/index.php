<?php
    session_start();
    include('Action/connect/connect.php');
    if(isset($_SESSION['login'])&& $_SESSION['login']==true){
        header('location: PHP/index.php');
    }
    if(isset($_GET['newpass'])){
        $newpass=$_GET['newpass'];
        $newpass= md5($newpass);
        $newpass= password_hash($newpass,PASSWORD_DEFAULT);

        $code=$_GET['code'];
        $email=$_GET['email'];
        $sql = "SELECT * FROM user WHERE uemail='$email' && code=$code";
        $result = $con->query($sql);
        if($result->num_rows!=0){
            $sql = "UPDATE user SET upass='$newpass' WHERE uemail='$email' && code=$code";
            $con->query($sql);
            echo "<script>alert('Password reset successfully');window.location.href='login.php';</script>";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="CSS_JS_in_bootstrap/css/bootstrap.min.css">
    <script src="CSS_JS_in_bootstrap/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="CSS/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <title>Document</title>
    <style>
        body{
            background-color: #fff;
        }
        a{
            cursor: pointer
            pointer10px;
            display: block;
            float: left;
            cursor: pointer;
            padding: 10px;
        }
        a:hover{
            color: crimson;
        }
        .btn-login{
            cursor: pointer;
            padding: 15px;
            width: 100%;
            height: 100%;
        }
    </style>
</head>
<body>
    <div class="main-login">
        <div class="frm-login">
            <div class="logo my-3">
                <img width="40%" src="Image/logo-news.png" alt="">
            </div>
            <div class="header">
                Login Form
            </div>
            <form class="url">
                <div class="body">
                    <label for="email">Email <span class="text-danger">*</span></label>
                    <input type="email" name="txt-email" id="email" class="form-control">
                    <label for="pass">Password <span class="text-danger">*</span></label>
                    <input type="password" name="txt-pass" id="pass" class="form-control">
                </div>
                <footer>
                    <div class="btn-login btn btn-primary">
                        <i class="fas fa-save"></i> Login
                    </div>
                </footer>
            </form>
        </div>
    </div>
    
</body>
<script>
    $(document).ready(function(){
        $('.btn-login').click(function(){
            var email=$('#email');
            var pass=$('#pass');
            if(email.val()==""){
                alert("Please input email");
                return;
            }
            if(pass.val()==""){
                alert("Please input password");
                return;
            }
            $.ajax({
                // url:`../Action/getTableCategory.php`,
                url:`Action/activities/login.php`,
                type:'POST',
                data:{email:email.val(),pass:pass.val()},
                // contentType:false,
                cache:false,
                // processData:false,
                dataType:"json",
                beforeSend:function(){
                        //work before success 
                },
                success:function(data){  
                    if(data.dpl==true){
                        window.location.href="PHP/index.php";
                    }else{
                        alert("Please login again");
                    }
                }				
            }); 
        })
    })
</script>
</html>