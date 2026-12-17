<script src="../java/alert.js"></script>
<?php
include('../connect.php');
/**
 * @var mysqli $conn
 */
$prod_id = $_GET['prod_id'];

$delete = mysqli_query($conn ,
"delete from products where prod_id = '$prod_id'"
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