<?php
    $img=$_FILES['img'];
    $imgName=$img['name'];
    $imgEx=pathinfo($imgName,PATHINFO_EXTENSION);
    $nameRand=rand(0000000,9999999).time();
    $imgTemp=$img['tmp_name'];
    move_uploaded_file($imgTemp,"../Move_Image/".$nameRand.".".$imgEx);
    $return['imgName']=$nameRand.".".$imgEx;
    echo json_encode($return);
?>