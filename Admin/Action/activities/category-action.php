<?php
    include "../connect/connect.php";
    $id = $_POST['id'];
    $check_upd = $_POST['check-upd'];
    $name = $_POST['name'];
    $od = $_POST['od'];
    $status = $_POST['status'];
    $img = $_POST['txt-img'];
    $res['upd']=false;
    if($check_upd==0){
        $sql = "INSERT INTO category VALUES (null, '$name', '$img', '$od', '$status')";
        $con->query($sql);
    }
    else{
        $sql = "UPDATE category SET Name = '$name', OD = '$od', Status = '$status', Image = '$img' WHERE Category_ID = '$id'";
        $con->query($sql);
        $res['upd']=true;
    }
    echo json_encode($res);
?>