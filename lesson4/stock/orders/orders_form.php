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
            $('#prod_id').keyup(function (e) { 
                e.preventDefault();
                var prod_id = $('#prod_id').val();
                $.get('./get_orders.php',{
                    prod_id : prod_id
                },
                function(output){
                    $('#prod_name').val(output);
                }       
            );
                $.get('./get_sprice.php',{
                    prod_id : prod_id
                },
                function(output){
                    $('#o_sprice').val(output);
                }       
            );
            // ຄິດໄລ່ເງິນລວມ
            $('#o_price').keyup(function (e) { 
                var o_sprice = parseInt($('#o_sprice').val());
                var o_qty = parseInt($('#o_qty').val());
                var  totals = parseInt(o_sprice * o_qty) || 0;
                $('#o_amount').val(totals);
            });
            $('#o_qty').keyup(function (e) { 
                var o_sprice = parseInt($('#o_sprice').val());
                var o_qty = parseInt($('#o_qty').val());
                var  totals = parseInt(o_sprice * o_qty) || 0;
                $('#o_amount').val(totals);
            });
            });
        });
    </script>
</head>

<body>
    <div class=" container-fluid py-4">
        <div class="row px-5">
            <div class=" col-md-4">
                <div class="card">
                    <div class=" card-header text-center  text-white bg-info">
                        <h3>ຟອມປ້ອນຂໍ້ມູນສິນຄ້າຂາຍອອກ</h3>
                    </div>
                    <div class=" card-body">
                        <form action="">
                            <div class="row">
                                <div class=" px-5 text-center">
                                    <label for="" class=" fw-medium mt-3 form-label text-center">ລະຫັດສິນຄ້າ</label>
                                    <input type="number" id="prod_id" class=" form-control text-center " placeholder="001 : ປ້ອນລະຫັດ">
                                </div>
                                <div class="col-md-1"></div>
                                <div class="col-md-5">
                                    <label for="" class=" fw-medium mt-3 form-label">ຊື່ສິນຄ້າ</label>
                                    <input type="text" id="prod_name" class=" form-control" placeholder="ສະແດງຊື່ສິນຄ້າ" readonly>
                                    <label for="" class=" fw-medium mt-3 form-label">ຈຳນວນ</label>
                                    <input type="number" id="o_qty" class=" form-control" placeholder="ປ້ອນຈຳນວນ : 1 - 1000">
                                </div>
                                <div class=" col-md-5">
                                    <label for="" class=" fw-medium mt-3 form-label">ລາຄາຂາຍ</label>
                                    <input type="number" id="o_sprice" class=" form-control" placeholder="ສະແດງລາຄາ" readonly>
                                    <label for="" class=" fw-medium mt-3 form-label">ສະແດງເງິນລວມ</label>
                                    <input type="number" id="o_amount" class=" form-control" placeholder="ສະແດງເງິນລວມ" readonly>
                                </div>
                                <div class="col-md-1"></div>
                                <div class=" px-5">
                                    <label for="" class=" fw-medium mt-3 form-label ">ໝາຍເຫດ</label>
                                    <textarea name="" id="remark" placeholder="ບໍ່ບັງຄັບ" class=" form-control "></textarea>
                                </div>
                            </div>
                            <div class="text-center py-4">
                                <button type="button" class="btn btn-outline-success send me-3"><i class=" fas me-1 fa-save"></i>ບັນທຶກຂໍ້ມູນ</button>
                                <button type="button" class="btn btn-outline-danger send"><i class=" fas me-1 fa-eraser"></i>ລ້າງຂໍ້ມູນ</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>