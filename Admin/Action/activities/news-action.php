<?php
    date_default_timezone_set("Asia/Phnom_Penh");
    include "../connect/connect.php";
    $id = $_POST['id'];
    $check_upd = $_POST['check-upd'];
    $title = $_POST['title'];
    $post_date = date("Y-m-d H:i:sA");
    $description = $_POST['description'];
    $location = $_POST['location'];
    $view = 0;
    // $slug = $_POST['slug'];
    // $slug = str_replace(' ', '-', $title);
    $slug = 'test-slug';
    $is_live = $_POST['is_live'];
    if($is_live==1){
        $live = "";
    }else{
        $live = $_POST['live'];
    }
    $category_id = $_POST['category_id'];
    $user_id = 1;
    $od = $_POST['od'];
    $status = $_POST['status'];
    $img = $_POST['txt-img'];
    $res['upd']=false;
    if($check_upd==0){
        $sql = "INSERT INTO news VALUES (null,'$post_date', '$title', '$img', '$description', '$location','$od', '$view', '$slug','$status', '$is_live', '$live','$user_id', '$category_id')";
        $con->query($sql);
    }
    else{
        $sql = "UPDATE news SET title = '$title',slug = '$slug', od = '$od', status = '$status', image = '$img', description = '$description', location = '$location', is_live = '$is_live', live_link = '$live', category_id = '$category_id' WHERE id = '$id'";
        $con->query($sql);
        $res['upd']=true;
    }
    echo json_encode($res);
?>