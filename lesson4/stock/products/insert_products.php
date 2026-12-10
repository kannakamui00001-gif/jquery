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

$select = mysqli_query($conn ,
"select * from products where pro_id = '$pro_id'"
);

$check = mysqli_num_rows($select);

if($check != 0 ){
    echo "
    <script>
        Swal.fire({
        icon: 'error',
        title: 'ບັນທຶກຂໍ້ມູນບໍ່ສຳເລັດ',
        text: 'ມີລະຫັດສິນຄ້ານີ້ຢ່ແລ້ວ',
})
    </script>
    ";
}else{
$sql = "insert into products (pro_id , cate_id , pro_name, qty , sprice , bprice , remark ) values ('$pro_id' , '$cate_id' , '$pro_name', '$qty' , '$sprice' , '$bprice' , '$remark' ) ";
$insert = mysqli_query($conn, $sql);

if (!$insert) {
    echo "
    <script>
        Swal.fire({
            icon: 'error',
            title: 'ບໍ່ສາມາດບັນທຶກຂໍ້ມູນໄດ້',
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
            title: 'ບັນທຶກຂໍ້ມູນສຳເລັດ',
            width: '300px'
        }).then(function(r){
            if(r.isConfirmed){
            location = './select_products.php'
            }
        })
    </script>
    ";
}
}