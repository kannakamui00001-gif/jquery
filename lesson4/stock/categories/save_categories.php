<script src="../java/alert.js"></script>
<?php
$cate_id = $_GET['cate_id'];
$cate_name = $_GET['cate_name'];
$remark = $_GET['remark'];

include('../connect.php');
/** @var mysqli $conn */

$sql = "update categories set cate_name = '$cate_name' , remark = '$remark' where cate_id = '$cate_id'";
$update = mysqli_query($conn, $sql);
if ($update) {
    echo "
        <script>
            Swal.fire({
                icon: 'success',
                title: 'ແກ້ໄຂຂໍ້ມູນສຳເລັດ',
                position: 'center',
                showConfirmButton: false,
                timer: 1500
            })

            window.setTimeout(function () {
                location = 'select_categories.php';
            }, 1500);
        </script>     
        ";
}
?>