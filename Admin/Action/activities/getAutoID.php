<?php
    include "../connect/connect.php";
    $tableName=$_POST['tableName'];
    $frm_li=$_POST['frm_li'];
    $pk_array=array('Category_ID','id','id','id','','id');
    $sql = "SELECT * FROM $tableName ORDER BY ".$pk_array[$frm_li]." DESC LIMIT 1";
    $result = $con->query($sql);
    $res['id']=0;
    if ($result->num_rows > 0) {
        $col=$result->fetch_array();
        $res['id'] = $col[0]+1;
    }else{
        $res['id'] = 1;
    }
    echo json_encode($res);
?>