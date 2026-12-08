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
            $('.delete').on('click', function(e) {
                e.preventDefault();
                const href = $(this).attr("href");
                Swal.fire({
                    title: 'ທ່ານຕ້ອງການລົບຂໍ້ມູນບໍ່',
                    icon: 'warning',
                    showCloseButton: true,
                    showCancelButton: true,
                    focusConfirm: false,
                    confirmButtonText: 'ຕົກລົງ',
                    confirmButtonColor: 'blue',
                    cancelButtonText: 'ຍົກເລິກ',
                    cancelButtonColor: 'red',
                }).then(function(result){
                    if (result.isConfirmed){
                        document.location.href = href;
                    }
                })
            });
        });
    </script>
</head>

<body>
    <div class=" container-fluid py-5">
        <div class="card">
            <div class=" card-header bg-success text-light text-center">
                <h2>ລາຍງານຂໍ້ມູນ</h2>
            </div>
            <table class=" table table-hover table-striped table-bordered  mb-0 mt-3">
                <thead class=" text-white text-center" style=" font-size: 20px;">
                    <tr>
                        <th style="background-color: purple;" >ລຳດັບ</th>
                        <th style="background-color: purple;" >ຊື່ປະເພດສິນຄ້າ</th>
                        <th style="background-color: purple;" >ໝາຍຫດ</th>
                        <th style="background-color: orange;" >ແກ້ໄຂ</th>
                        <th style="background-color: red;" >ລົບ</th>
                    </tr>
                </thead>
                <tbody style=" font-size: 20px;">
                    <?php

                    include('../connect.php');
                    /**
                     * @var mysqli $conn
                     */

                    $sql = "select * from categories";
                    $select = mysqli_query($conn, $sql);


                    $a = 1;
                    while ($data = mysqli_fetch_array($select)) {



                    ?>

                        <tr>
                            <td><?php echo $a; ?></td>
                            <td><?php echo $data['cate_name'] ?></td>
                            <td><?php echo $data['remark'] ?></td>
                            <td class="text-center"><a href="./update_categories.php?cate_id=<?php echo $data['cate_id'] ?>" class=" btn btn-warning"><i class=" fas fa-cog fa-spin update "></i> ແກ້ໄຂ</a></td>
                            <td class="text-center"><a href="./delete_categories.php?cate_id=<?php echo $data['cate_id'] ?>" class=" btn btn-danger delete"><i class=" fas fa-trash "></i> ລົບ</a></td>
                        </tr>

                    <?php

                        $a++;
                    }

                    ?>
                </tbody>
            </table>

        </div>
    </div>
</body>

</html>