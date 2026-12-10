<script src="../java/alert.js"></script>
<?php
include('../connect.php');
/**
 * @var mysqli $conn
 */
$pro_id = $_GET['pro_id'];

$delete = mysqli_query($conn ,
"delete from products where pro_id = '$pro_id'"
);

if ($delete) {
    echo "
    <script>
            location = './select_products.php'
    </script>
    ";
} else {
    echo "
    ລົບຂໍ້ມູນບໍ່ສຳເັລດ
    ";
}
?>