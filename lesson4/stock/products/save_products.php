<?php

include('../connect.php');
/**
 * @var mysqli $conn
 */
$cate_id = $_GET['cate_id'];
$prod_id = $_GET['prod_id'];
$qty = $_GET['qty'];
$prod_name = $_GET['prod_name'];
$bprice = $_GET['bprice'];
$sprice = $_GET['sprice'];
$remark = $_GET['remark'];

$sql = "update products set 
cate_id = '$cate_id',
prod_name = '$prod_name',
qty = '$qty',
bprice = '$bprice',
sprice = '$sprice',
remark = '$remark'
where prod_id = '$prod_id'
";
$insert = mysqli_query($conn, $sql);

if (!$insert) {
    echo "
    <script>
        Swal.fire({
            icon: 'error',
            title: 'ບໍ່ສາມາດແກ້ໄຂຂໍ້ມູນໄດ້',
            width: '300px'
        }).then(function(r){
            if(r.isConfirmed){
            location = './form_products.php'
            }
        })
    </script>
    ";
} else {
    echo "
    <script>
        Swal.fire({
            icon: 'success',
            title: 'ແກ້ໄຂຂໍ້ມູນສຳເລັດ',
            width: '300px'
        }).then(function(r){
            if(r.isConfirmed){
            location = './select_products.php'
            }
        })
    </script>
    ";
}