<?php
    include "../connect/connect.php";
    include "../Composible/Enum/ContentType.php";
    $id = $_POST['id'];
    $check_upd = $_POST['check-upd'];
    $question = $_POST['question'];
    $answer = $_POST['answer'];
    $od = $_POST['od'];
    $status = $_POST['status'];
    $typeOfContent = ContentType::getFAQ();
    $res['upd']=false;
    if($check_upd==0){
        $sql = "INSERT INTO content VALUES (null, '$typeOfContent','$question', '$answer', '$od', '$status')";
        $con->query($sql);
    }
    else{
        $sql = "UPDATE content SET Title = '$question', description = '$answer', num_order = '$od', status = '$status' WHERE id = '$id'";
        $con->query($sql);
        $res['upd']=true;
    }
    echo json_encode($res);
?>