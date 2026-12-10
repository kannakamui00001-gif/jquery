<?php

include('../connect.php');
/**
 * @var mysqli $conn
 */
$cate_id = $_GET['cate_id'];
$pro_id = $_GET['pro_id'];
$qty = $_GET['qty'];
$pro_name = $_GET['pro_name'];
$bprice = $_GET['bprice'];
$sprice = $_GET['sprice'];
$remark = $_GET['remark'];
$sql = "update products set 
cate_id = '$cate_id',
pro_name = '$pro_name',
qty = '$qty',
bprice = '$bprice',
sprice = '$sprice',
remark = '$remark'
where pro_id = '$pro_id'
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
    </>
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