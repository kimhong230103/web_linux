<?php
    include "../connect/connect.php";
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
    $array_column_search = array("news.id","news.title",'category.Name');
    $array_column_sort = array("news.id","news.title","news.view",'news.od');
    $field = $array_column_search[$num_field];
    $field_sort = $array_column_sort[$num_sort_field];
    if($isSearch==1){
        if($isSort){
            if($arrar_feild[1]== 0){
                $sqlCount="SELECT news.*, category.Name FROM news INNER JOIN category ON news.category_id = category.Category_ID WHERE $field='$text_search' ORDER BY $field_sort $order_by";
                $sql = "SELECT news.*, category.Name FROM news INNER JOIN category ON news.category_id = category.Category_ID WHERE $field='$text_search' ORDER BY $field_sort $order_by LIMIT $s,$e";
            }else{
                $sqlCount="SELECT news.*, category.Name FROM news INNER JOIN category ON news.category_id = category.Category_ID WHERE $field LIKE '%$text_search%' ORDER BY $field_sort $order_by";
                $sql = "SELECT news.*, category.Name FROM news INNER JOIN category ON news.category_id = category.Category_ID WHERE $field LIKE '%$text_search%' ORDER BY $field_sort $order_by LIMIT $s,$e";
            }
        }else{
          if($arrar_feild[1]== 0){
                $sqlCount="SELECT news.*, category.Name FROM news INNER JOIN category ON news.category_id = category.Category_ID WHERE $field='$text_search' ORDER BY id $order_by";
                $sql = "SELECT news.*, category.Name FROM news INNER JOIN category ON news.category_id = category.Category_ID WHERE $field='$text_search' ORDER BY id $order_by LIMIT $s,$e";
            }else{
                $sqlCount="SELECT news.*, category.Name FROM news INNER JOIN category ON news.category_id = category.Category_ID WHERE $field LIKE '%$text_search%' ORDER BY id $order_by";
                $sql = "SELECT news.*, category.Name FROM news INNER JOIN category ON news.category_id = category.Category_ID WHERE $field LIKE '%$text_search%' ORDER BY id $order_by LIMIT $s,$e";
            }  
        }
        
        
    }else{
        if($isSort){
            $sqlCount="SELECT news.*, category.Name FROM news INNER JOIN category ON news.category_id = category.Category_ID ORDER BY $field_sort $order_by";
            $sql = "SELECT news.*, category.Name FROM news INNER JOIN category ON news.category_id = category.Category_ID ORDER BY $field_sort $order_by LIMIT $s,$e";
        }else{
            $sqlCount="SELECT news.*, category.Name FROM news INNER JOIN category ON news.category_id = category.Category_ID ORDER BY id $order_by";
            $sql = "SELECT news.*, category.Name FROM news INNER JOIN category ON news.category_id = category.Category_ID ORDER BY id $order_by LIMIT $s,$e";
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
                'id'=> $col[0],
                'post_date'=>$col[1],
                'title'=>$col[2],
                'image'=>$col[3],
                'description'=>$col[4],
                'location'=>$col[5],
                'od'=>$col[6],
                'view'=>$col[7],
                'slug'=>$col[8],
                'status'=>$col[9],
                'is_live'=>$col[10],
                'live'=>$col[11],
                'user_id'=>$col[12],
                'category_id'=>$col[13],
                'category_name'=>$col[14],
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