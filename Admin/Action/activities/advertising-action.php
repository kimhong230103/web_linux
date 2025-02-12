<?php
    include "../connect/connect.php";
    $id = $_POST['id'];
    $check_upd = $_POST['check-upd'];
    $url = $_POST['url'];
    $type = $_POST['type'];
    $status = $_POST['status'];
    $location = $_POST['location'];
    $img = $_POST['txt-img'];
    $user_id = 1;
    $res['upd']=false;
    if($check_upd==0){
        $sql = "INSERT INTO advertising VALUES (null, '$user_id', '$url', '$location', '$type','$status','$img')";
        $con->query($sql);
    }
    else{
        $sql = "UPDATE advertising SET url = '$url', location = '$location', status = '$status', image = '$img', type = '$type' WHERE id = '$id'";
        $con->query($sql);
        $res['upd']=true;
    }
    echo json_encode($res);
?>