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
        
    </script>
</head>

<body style="background-color: salmon;">
    <div class=" container-fluid mt-4">
        <div class="row justify-content-center">
            <div class=" col-md-4">
                <div class="card shadow rounded-4 overflow-hidden">
                    <div class="card-header bg-info text-center">
                        <h2><span class="text-success ">ຟອມ</span>ບັນທຶກຂໍ້ມູນ<span class="text-secondary ">ນຳເຂົ້າ</span>ສິນຄ້າ</h2>
                    </div>
                    <div class=" card-body">
                        <form action="">
                            <?php date_default_timezone_set('asia/vientiane'); ?>

                            <div class="row">
                                <div class=" col-md-6">
                                    <label for="" class=" fw-medium mt-3 form-label">ປ້ອນລະຫັດສິນຄ້າ</label>
                                    <input type="text" name="prod_id" id="prod_id" class=" form-control" placeholder="ກະລຸນາປ້ອນ ລະຫັດສິນຄ້າ">
                                    <label for="" class=" fw-medium mt-3 form-label">ຊື່ສິນຄ້າ</label>
                                    <input type="text" name="prod_name" id="prod_name" class=" form-control" placeholder="ກະລຸນາປ້ອນ ຊື່ສິນຄ້າ">
                                </div>
                                <div class="col-md-6">
                                    <label for="" class=" fw-medium mt-3 form-label">ຈຳນວນຮັບເຂົ້າ</label>
                                    <input type="text" name="r_qty" id="r_qty" class=" form-control" placeholder="ກະລຸນາປ້ອນ ຈຳນວນຮັບເຂົ້າ">
                                    <label for="" class=" fw-medium mt-3 form-label">ລວມເປັນເງິນ</label>
                                    <input type="text" name="r_amount" id="r_amount" class=" form-control" placeholder="ກະລຸນາປ້ອນ ລວມເປັນເງິນ">
                                    <!-- <label for="" class=" fw-medium mt-3 form-label">ວັນທີເດືອນປີນຳເຂົ້າ</label>
                                    <input type="date" name="r_date" id="r_date" class=" form-control " value="<?= date('Y-m-d') ?>">
                                    <label for="" class=" fw-medium mt-3 form-label">ເວລານໍາເຂົ້າ</label>
                                    <input type="time" name="r_time" id="r_time" class=" form-control " value="<?= date('H:i') ?>"> -->
                                </div>
                                <div class="text-center">
                                    <label for="" class=" fw-medium mt-3 form-label">ໝາຍເຫດ</label>
                                    <textarea name="remark" id="remark" class=" form-control text-center" placeholder="ບໍ່ບັງຄັບ"></textarea>
                                </div>
                            </div>
                            <div class=" text-center">
                                <button type="button" id="reset" class=" btn mt-3 me-2 btn-outline-danger"><i class="fas me-1 fa-eraser"></i>ລ້າງຂໍ້ມູນ</button>
                                <button type="button" id="send" class=" btn mt-3 me-3 btn-primary"><i class="fas me-1 fa-save"></i>ບັນທຶກຂໍ້ມູນ</button>
                            </div>
                        </form>
                    </div>
                    <div class=" card-footer d-none">
                        <div id="show"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>