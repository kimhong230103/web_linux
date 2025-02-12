<?php
    include "../connect/connect.php";
    $id = $_POST['id'];
    $sql = "SELECT news.description,news.is_live,news.live_link FROM news WHERE id = '$id'";
    $result = $con->query($sql);
    $data = [];
    while($col=$result->fetch_array()){
        $data[] = [
            'description' =>  $col[0],
            'is_live' =>  $col[1],
            'live_link' =>  $col[2]    
        ];
    }
    echo json_encode($data);