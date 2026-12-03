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
        $(document).ready(function () {
            $('.delete').on('click', function (e) {
                e.preventDefault();
                const href=$(this).altr('hret')
                swal.fire({
                    icon : 'warning',
                    title : 'ທ່ານຕ້ອງການລົບຂໍ້ມູນແທ້ບໍ່',
                    showCancelButton:true,
                    confirmButtonColor:'#3085d6',
                    cancelButtonColor:'#d33',
                    confirmButtonText:'OK'
                }).then((result) => {
                    if(result.value){
                        documment.location.href-href;
                    }
                });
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
            <table class=" table table-hover table-striped table-bordered text-center mb-0">
                <thead class=" table-dark" style=" font-size: 20px;">
                    <tr>
                        <th>ລຳດັບ</th>
                        <th>ຊື່ປະເພດສິນຄ້າ</th>
                        <th>ໝາຍຫດ</th>
                        <th>ແກ້ໄຂ</th>
                        <th>ລົບ</th>
                    </tr>
                </thead>
                <tbody>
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
                            <td><a href=""?cate_id=<?php echo $data['cate_id'] ?> class=" btn btn-primary"><i class=" fas fa-edit update"></i>ແກ້ໄຂ</a></td>
                            <td><a href="./delete_dategories.php?cate_id=<?php echo $data['cate_id'] ?>" class=" btn btn-danger delete" onclick=" return confirm('ທ່ານຕ້ອງການລົບແທ້ບໍ່')"><i class=" fas fa-eraser "></i>ລົບ</a></td>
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