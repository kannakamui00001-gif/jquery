<script src="../java/alert.js"></script>
<?php
include('../connect.php');
/**
 * @var mysqli $conn
 */
$prod_id = $_GET['prod_id'];
$r_qty = $_GET['r_qty'];
$r_bprice = $_GET['r_bprice'];
$r_amount = $_GET['r_amount'];
$remark = $_GET['remark'];
$sql = "INSERT INTO receives (prod_id , r_qty , r_bprice , r_amount , r_date , r_time , remark) VALUE ( '$prod_id' , '$r_qty' , '$r_bprice' , '$r_amount' , curdate() , curtime() , '$remark') ";
$inset = mysqli_query($conn, $sql);
if ($inset) {
    mysqli_query($conn, "update products set qty = qty+'$r_qty',bprice = '$r_bprice' where prod_id = '$prod_id'");
    echo "
    <script>
    Swal.fire({
    title: 'ບັນທຶກຂໍ້ມູນສຳເລັດ',
    icon: 'success',
    showConfirmButton: false,
    timer:1500
});

window.setTimeout(function(){
    location:relaod();
},1500);
    </script>
    
    ";
}


