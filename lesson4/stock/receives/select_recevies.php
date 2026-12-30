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
            $('#search').click(function(){
                var date1 = $('#date1').val();
                var date2 = $('#date2').val();
                $.get('search_receives.php',{
                    date1:date1,
                    date2:date2,
                },function (output) { 
                    $('.show_search').html(output);
                 });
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
    $re = mysqli_query($conn , "select r.r_id , p.prod_id , p.prod_name , r.r_qty , r.r_bprice , r.r_amount , r.r_date , r.r_time , r.remark from receives as r , products as p where p.prod_id = r.prod_id order by r.r_id desc");
    ?>
        <div class=" container-fluid py-4 ">
            <div class="card">
                <div class="card-header text-center bg-warning ">
                    ລາຍງາຍຂໍ້ມຸນການນຳເຂົ້າສິນຄ້າ
                </div>
                <div class="row px-4">
                    <div class="col-md-1"></div>
                    <div class=" col-md-4 mb-3 text-center">
                        ວັນທີ່ເລີ່ມຕົ້ນ
                        <input type="date" name="" id="date1" class=" form-control">
                    </div>
                    <div class=" col-md-4 mb-3 text-center">
                        ວັນທີ່ສິ້ນສຸດ
                        <input type="date" name="" id="date2" class=" form-control">
                    </div>
                    <div class=" col-md-3">
                        <button class=" btn btn-success mt-4" id="search"><i class=" fas fa-search"></i>ຄົ້ນຫາ</button>
                    </div>
                </div>
                <div class=" card-body">
                    <div class=" row">
                        <div class="show_search">
                            <table class=" table table-bordered table-sm table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th class=" bg-success">ລຳດັບ</th>
                                        <th class=" bg-success">ລະຫັດສິນຄ້າ</th>
                                        <th class=" bg-success">ຊື່ສິນຄ້າ</th>
                                        <th class=" bg-success">ຈຳນວນຮັບເຂົ້າ</th>
                                        <th class=" bg-success">ລາຄາຊື້</th>
                                        <th class=" bg-success">ເງິນລວມ</th>
                                        <th class=" bg-success">ວັນທີ່ ແລະ ເວລາຮັບເຂົ້າ</th>
                                        <th class=" bg-success">ໝາຍເຫດ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                </tbody>
                                <?php
                                $a=1;
                                while($row = mysqli_fetch_array($re)){

                                ?>
                                    <td><?php echo $a; ?></td>
                                    <td><?php echo $row['prod_id']; ?></td>
                                    <td><?php echo $row['prod_name']; ?></td>
                                    <td><?php echo $row['r_qty']; ?></td>
                                    <td><?php echo number_format($row['r_bprice'],0) . " ກິບ"; ?></td>
                                    <td><?php echo number_format($row['r_amount'],0) . " ກິບ"; ?></td>
                                    <td><?php echo $row['r_date'] . " " . $row['r_time'];  ?></td>
                                    <td><?php echo $row['remark']; ?></td>
                                </tr>
                                <?php
                                $a++;
                                };
                                ?>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</body>
</html>