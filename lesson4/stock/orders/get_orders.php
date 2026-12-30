<?php 

include('../connect.php');
/** @var mysqli $conn */

$prod_id = $_GET['prod_id'];

$sql = "select * from products where prod_id = '$prod_id'";
$select = mysqli_query($conn , $sql);
$show = mysqli_fetch_array($select);

if($show){
    echo $show['prod_name'];
}else{
    echo "ບໍ່ມີຂໍ້ມູນ";
}

?>
