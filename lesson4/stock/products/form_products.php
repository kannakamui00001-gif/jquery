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
                var prod_id = $('.prod_id').val().trim();
                var cate_id = $('.cate_id').val().trim();
                var prod_name = $('.prod_name').val().trim();
                var qty = $('.qty').val().trim();
                var sprice = $('.sprice').val().trim();
                var bprice = $('.bprice').val().trim();
                var remark = $('.remark').val().trim();

                if (!prod_id) {
                    Swal.fire({
                        icon: 'error',
                        title: 'ບໍ່ສາມາດບັນທຶກຂໍ້ມູນໄດ້',
                        text: 'ກະລຸນາປ້ອນລະຫັດສິນຄ້າ',
                        confirmButtonText: 'OK',
                        width: '300px'
                    })
                } else if (!cate_id) {
                    Swal.fire({
                        icon: 'error',
                        title: 'ບໍ່ສາມາດບັນທຶກຂໍ້ມູນໄດ້',
                        text: 'ກະລຸນາເລືອກປະເພດສິນຄ້າ',
                        confirmButtonText: 'OK',
                        width: '300px'
                    })
                } else if (!prod_name) {
                    Swal.fire({
                        icon: 'error',
                        title: 'ບໍ່ສາມາດບັນທຶກຂໍ້ມູນໄດ້',
                        text: 'ກະລຸນາຊື່ປະເພດສິນຄ້າ',
                        confirmButtonText: 'OK',
                        width: '300px'
                    })
                } else if (!qty) {
                    Swal.fire({
                        icon: 'error',
                        title: 'ບໍ່ສາມາດບັນທຶກຂໍ້ມູນໄດ້',
                        text: 'ກະລຸນາປ້ອນຈຳນວນ',
                        confirmButtonText: 'OK',
                        width: '300px'
                    })
                } else if (!bprice) {
                    Swal.fire({
                        icon: 'error',
                        title: 'ບໍ່ສາມາດບັນທຶກຂໍ້ມູນໄດ້',
                        text: 'ກະລຸນາປ້ອນລາຄາຊື້',
                        confirmButtonText: 'OK',
                        width: '300px'
                    })
                } else if (!sprice) {
                    Swal.fire({
                        icon: 'error',
                        title: 'ບໍ່ສາມາດບັນທຶກຂໍ້ມູນໄດ້',
                        text: 'ກະລຸນາປ້ອນລາຄາຂາຍ',
                        confirmButtonText: 'OK',
                        width: '300px'
                    })
                }else{
                    $.get('./insert_products.php',{
                        prod_id  : prod_id,
                        cate_id : cate_id,
                        prod_name : prod_name,
                        qty : qty,
                        bprice : bprice,
                        sprice : sprice,
                        remark : remark
                    },
                    function(output){
                        $('.show').html(output);
                    }               
                )
                }
            });
        });
    </script>
</head>

<body style="background-color: salmon; ">
    <div class=" container-fluid py-5 ">
        <div class="row">
            <div class=" col-md-4"></div>
            <div class=" col-md-4">
                <div class=" border-0 card shadow rounded-4 overflow-hidden">
                    <div class="card-header bg-info">
                        <h2 class=" text-center">ຟອມປ້ອນຂໍ້ມູນສິນຄ້າ</h2>
                    </div>
                    <div class=" border-0 card-body">
                        <form action="" onsubmit=" return false">
                            <div class=" row">
                                <div class=" col-md-6">
                                    <label for="" class=" fw-medium mt-3 form-label">ລະຫັດສິນຄ້າ</label>
                                    <input type="number" name="prod_id" id="" class=" prod_id form-control" placeholder="ກະລຸນາປ້ອນລະຫັດສິນຄ້າ">
                                    <label for="" class=" fw-medium mt-3 form-label">ປະເພດສິນຄ້າ</label>
                                    <select name="cate_id" id="" class="cate_id form-select">
                                        <option value="">ກະລຸນາເລືອກປະເພດສິນຄ້າ</option>
                                        <?php
                                        include('../connect.php');
                                        /**
                                         * @var mysqli $conn
                                         */
                                        $sql = "select * from categories";
                                        $select = mysqli_query($conn, $sql);

                                        while ($data = mysqli_fetch_array($select)) {


                                        ?>
                                            <option value="<?php echo $data['cate_id']; ?>"><?php echo $data['cate_name']; ?></option>
                                        <?php
                                        };
                                        ?>
                                    </select>
                                    <label for="" class=" fw-medium mt-3 form-label">ຊື່ສິນຄ້າ</label>
                                    <input type="text" name="prod_name" id="" class=" prod_name form-control" placeholder="ກະລຸນາປ້ອນຊື່ສິນຄ້າ">
                                </div>
                                <div class=" col-md-6">
                                    <label for="" class=" fw-medium mt-3 form-label">ຈຳນວນ</label>
                                    <input type="number" name="qty" id="" class=" qty form-control" placeholder="ກະລຸນາປ້ອນຈຳນວນ">
                                    <label for="" class=" fw-medium mt-3 form-label">ລາຄາຊື້</label>
                                    <input type="number" name="bprice" id="" class=" bprice form-control" placeholder="000.0">
                                    <label for="" class=" fw-medium mt-3 form-label">ລາຄາຂາຍ</label>
                                    <input type="number" name="sprice" id="" class=" sprice form-control" placeholder="000.0">
                                </div>
                            </div>
                            <label for="" class=" fw-medium mt-3 form-label">ຄວາມຄິດເຫັນ</label>
                            <textarea name="remark" id="" class="remark form-control" placeholder="ກະລຸນາປ້ອນຄວາມຄິດເຫັນ/ບໍ່ບັດຄັບ"></textarea>
                            <div class=" py-3 d-flex justify-content-center gap-3">
                                <button type="button" class=" btn btn-outline-danger reset"><i class=" fas fa-eraser me-1 "></i>ລ້າງ</button>
                                <button type="button" class=" btn btn-info send"><i class=" fas fa-paper-plane me-1 "></i>ສົ່ງ</button>
                            </div>
                        </form>
                    </div>
                    <div class=" card-footer border-0">
                        <div class="show"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>