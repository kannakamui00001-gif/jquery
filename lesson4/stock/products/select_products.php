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

            $('.search').keyup(function() {
                var search = $('.search').val();
                $.get('./data_search.php', {
                        search: search
                    },
                    function(output) {
                        $('.table').html(output);
                    }
                );
            });

            $('.delete').click(function(e) {
                e.preventDefault();
                const link = $(this).attr('href');
                Swal.fire({
                    title: 'ທ່ານຕ້ອງການລົບຂໍ້ມູນແທ້ບໍ່',
                    icon: 'warning',
                    showCloseButton: true,
                    showCancelButton: true,
                    focusConfirm: false,
                    confirmButtonText: 'ຍຶນຍັນ',
                    cancelButtonText: 'ຍົກເລີກ',
                }).then(function(r) {
                    if (r.isConfirmed) {
                        location = link;
                    }
                })
            });
        });
    </script>
</head>

<body style=" background-color: salmon;">
    <div class=" container-fluid py-5">
        <div class="card shadow rounded-4 overflow-hidden">
            <div class=" card-header bg-success">
                <h2 class=" text-center">ຕາຕະລາງຂໍ້ມູນສິນຄ້າ</h2>
            </div>
            <div class=" card-body">
                <div class="mb-3 d-flex justify-content-center">
                    <a href="./form_products.php" class=" btn btn-info"><i class="fas fa-add"></i>ເພີ່ມຂໍ້ມູນ</a>
                </div>
                <div class=" mt-3 mb-3">
                    <input type="text" name="" id="" class="search form-control text-center" placeholder="ຄົ້ນຫາຂໍ້ມູມ">
                </div>
                <div>
                    <table class=" table table-striped table-hover table-bordered table-sm">
                        <thead class=" text-center">
                            <tr>
                                <th class=" bg-success">ລຳດັບ</th>
                                <th class=" bg-success">ລະຫັດສິນຄ້າ</th>
                                <th class=" bg-success">ຊື່ສິນຄ້າ</th>
                                <th class=" bg-success">ປະເພດສິນຄ້າ</th>
                                <th class=" bg-success">ຈຳນວນ</th>
                                <th class=" bg-success">ລາຄາຊື້</th>
                                <th class=" bg-success">ລາຄາຂາຍ</th>
                                <th class=" bg-success">ໝາຍເຫດ</th>
                                <th class=" bg-warning">ແກ້ໄຂ</th>
                                <th class=" bg-danger">ລົບ</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php

                            include('../connect.php');
                            /**
                             * @var mysqli $conn
                             */
                            $sql = "select c.cate_name , p.prod_id , p.prod_name , p.qty , p.bprice , p.sprice , p.remark from products p , categories c where p.cate_id = c.cate_id";
                            $select = mysqli_query($conn, $sql);

                            $a = 1;
                            while ($data = mysqli_fetch_array($select)) {
                            ?>

                                <tr>
                                    <td><?php echo $a; ?></td>
                                    <td><?php echo $data['prod_id']; ?></td>
                                    <td><?php echo $data['cate_name']; ?></td>
                                    <td><?php echo $data['prod_name']; ?></td>
                                    <td><?php echo $data['qty']; ?></td>
                                    <td><?php echo number_format($data['bprice'], 0); ?> ກີບ</td>
                                    <td><?php echo number_format($data['sprice'], 0); ?> ກີບ</td>
                                    <td><?php echo $data['remark']; ?></td>
                                    <td><a href="./update_products.php?prod_id=<?php echo $data['prod_id']; ?>" class=" btn btn-warning"><i class="fas fa-cog fa-spin me-1"></i>ແກ້ໄຂ</a></td>
                                    <td><a href="./delete_producs.php?prod_id=<?php echo $data['prod_id']; ?>" class=" btn btn-danger delete"><i class="fas fa-trash me-1"></i>ລົບ</a></td>
                                </tr>
                            <?php
                                $a++;
                            };
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>

</html>