<?php
    include "../connect/connect.php";
    include "../Composible/Enum/ContentType.php";
    $s=$_POST['start'];
    $e=$_POST['end'];
    $text_search = $_POST['text_search'];
    $field_search = $_POST['field_search'];
    $order_by = $_POST['order_by'];
    $field_sort_by = $_POST['field_sort_by'];
    $arrar_feild = explode(" ",$field_search);
    $arrar_sort = explode(" ",$field_sort_by);
    $num_field = (int)$arrar_feild[0];
    $num_sort_field = (int)$arrar_sort[0];
    $isSearch = $_POST['isSearch'];
    $isSort=$_POST['isSort'];
    $array_column_search = array("id","title","description");
    $array_column_sort = array("id","title","description","num_order");
    $field = $array_column_search[$num_field];
    $field_sort = $array_column_sort[$num_sort_field];

    //if function get value is static method 

    $typeOfContent=ContentType::getFAQ();

    //if function get value is not static method 
    // $content_type = new ContentType();
    // $content_type->getFAQ();

    $TABLE_NAME = "content";
    if($isSearch==1){
        if($isSort){
            if($arrar_feild[1]== 0){
                $sqlCount="SELECT * FROM $TABLE_NAME WHERE $field='$text_search' AND type = $typeOfContent ORDER BY $field_sort $order_by";
                $sql = "SELECT * FROM $TABLE_NAME WHERE $field='$text_search' AND type = $typeOfContent ORDER BY $field_sort $order_by LIMIT $s,$e";
            }else{
                $sqlCount="SELECT * FROM $TABLE_NAME WHERE $field LIKE '%$text_search%' AND type = $typeOfContent ORDER BY $field_sort $order_by";
                $sql = "SELECT * FROM $TABLE_NAME WHERE $field LIKE '%$text_search%' AND type = $typeOfContent ORDER BY $field_sort $order_by LIMIT $s,$e";
            }
        }else{
          if($arrar_feild[1]== 0){
                $sqlCount="SELECT * FROM $TABLE_NAME WHERE $field='$text_search' AND type = $typeOfContent ORDER BY id $order_by";
                $sql = "SELECT * FROM $TABLE_NAME WHERE $field='$text_search' AND type = $typeOfContent ORDER BY id $order_by LIMIT $s,$e";
            }else{
                $sqlCount="SELECT * FROM $TABLE_NAME WHERE $field LIKE '%$text_search%' AND type = $typeOfContent ORDER BY id $order_by";
                $sql = "SELECT * FROM $TABLE_NAME WHERE $field LIKE '%$text_search%' AND type = $typeOfContent ORDER BY id $order_by LIMIT $s,$e";
            }  
        }
        
        
    }else{
        if($isSort){
            $sqlCount="SELECT * FROM $TABLE_NAME WHERE type = $typeOfContent ORDER BY $field_sort $order_by";
            $sql = "SELECT * FROM $TABLE_NAME WHERE type = $typeOfContent ORDER BY $field_sort $order_by LIMIT $s,$e";
        }else{
            $sqlCount="SELECT * FROM $TABLE_NAME WHERE type = $typeOfContent ORDER BY id $order_by";
            $sql = "SELECT * FROM $TABLE_NAME WHERE type = $typeOfContent ORDER BY id $order_by LIMIT $s,$e";
        }
        
    }
    $resultCount = $con->query($sqlCount);
    $count = $resultCount->num_rows;
    $result = $con->query($sql);
    $res = array();
    if($result->num_rows > 0) {
        while($col=$result->fetch_array()) {

                //XML data format

                /*<tr>
                    <td><?php echo $col[0] ?></td>
                    <td><?php echo $col[1] ?></td>
                    <td><img src="../Image/profile.png" alt=""></td>
                    <td><?php echo $col[3] ?></td>
                    <td><?php echo $col[4] ?></td>
                </tr>*/
            
            // JSON data format

            $res[] = [
                'id' => $col[0],
                'type' => $col[1],
                'question' => $col[2],
                'answer' => $col[3],
                'OD'=>$col[4],
                'Status' => $col[5],
                'count' => $count
            ];
        }
    }

    //JSON data format

    // if ($result->num_rows > 0) {
    //     while($row = $result->fetch_assoc()) {
    //         $res[] = $row;
    //     }
    // }
    echo json_encode($res);
?>