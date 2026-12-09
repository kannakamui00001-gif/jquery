<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../fontawesome-free-7.3.1-web/css/all.min.css">
    <script src="../java/jquery.js"></script>
    <script src="../java/alert.js"></script>
    <script>
        $(document).ready(function() {
            $('.send').click(function(e) {
                e.preventDefault();
                var cate_id = $('.cate_id').val().trim();
                var cate_name = $('.cate_name').val().trim();
                var remark = $('.remark').val().trim();
                if (!cate_name) {
                    Swal.fire({
                        icon: 'error',
                        title: 'ກະລຸນາປ້ອນຊື່',
                        position: 'top',
                        showConfirmButton: false,
                        timer: 1500
                    })
                } else {
                    $.get('./save_categories.php', {
                            cate_id: cate_id,
                            cate_name: cate_name,
                            remark: remark
                        },
                        function(output) {
                            $('.show').html(output);
                        }
                    );
                }
            });
        });
    </script>
</head>

<body>
    <?php
    include('../connect.php');
    /**
     * @var mysqli $conn
     */
    $cate_id = mysqli_real_escape_string($conn, $_GET['cate_id']);
    $data = null;

    $sql = "select * from categories where cate_id = '$cate_id'";
    $select = mysqli_query($conn, $sql);
    $data = mysqli_fetch_array($select);
    ?>
    <div class="container-fluid py-5">
        <div class="row">
            <div class=" col-md-4"></div>
            <div class=" col-md-4 ">
                <div class="border-0 card shadow rounded-4 overflow-hidden">
                    <div class=" border-0 card-header bg-warning text-white">
                        <h2 class=" text-center">ຟອມແກ້ໄຂ</h2>
                    </div>

                    <div class=" border-0 card-body">
                        <form action="">
                            <label for="" class="fw-medium  mt-3 form-label"> ລະຫັດປະເພດສິນຄ້າ </label>
                            <input type="text" name="cate_id" id="" class="cate_id form-control" value="<?php echo $data['cate_id'] ?>" readonly>
                            <label for="" class="fw-medium  mt-3 form-label"> ປະເພດສິນຄ້າ </label>
                            <input type="text" name="cate_name" id="" class="cate_name form-control" value="<?php echo $data['cate_name'] ?>">
                            <label for="" class="fw-medium  mt-3 form-label"> ຄວາມຄິດເຫັນ </label>
                            <textarea name="remark" id="" class="remark form-control"><?php echo $data['remark'] ?></textarea>
                            <div class=" mt-3 text-center ">
                                <a href="./select_categories.php" class=" btn btn-outline-danger" role="button"><i class=" fas fa-arrow-alt-circle-left"></i> ກັບຄືນ</a>
                                <button type="button" class=" btn btn-warning send"><i class=" fas fa-pen"></i>ແກ້ໄຂ</button>
                            </div>
                        </form>
                    </div>
                    <div class=" border-0 card-footer bg-info d-none">
                        <div class="show"></div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</body>

</html>