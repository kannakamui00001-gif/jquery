<?php 

    include('../connect.php');
    /**
     * @var mysqli $conn
     */
    $cate_id=$_GET['cate_id'];
    $sql = "delete from categories where cate_id = '$cate_id'";
    $delete = mysqli_query($conn , $sql);
    if($delete){
        echo "
        
        <script>
        location='./select_categories.php';
        </script>
        
        ";
    }else{
        echo "ລົບຂໍ້ມູນບໍ່ສຳເລັດ";
    }
    

?>