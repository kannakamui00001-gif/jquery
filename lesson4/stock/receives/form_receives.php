<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../fontawesome-free-7.3.1-web/css/all.min.css">
    <script src="../java/jquery.js"></script>
    <script src="../java/alert.js"></script>
    <title>Document</title>
    <script>
        $(document).ready(function() {
            $('#prod_id').keyup(function() {
                var prod_id = $('#prod_id').val();
                $.get('./get_prod_name.php', {
                    prod_id: prod_id
                }, function(output) {
                    $("#prod_name").val(output);

                });

                $.get('./get_bprice.php', {
                    prod_id: prod_id
                }, function(output) {
                    $("#r_bprice").val(output);
                });

                // ການຄິດໄລ່ເງິນລວມ
                $('#r_bprice').keyup(function() {
                    var r_bprice = parseInt($("#r_bprice").val());
                    var r_qty = parseInt($("#r_qty").val());
                    var totals = parseInt(r_bprice * r_qty) || 0;
                    $("#r_amount").val(totals);
                });
                $('#r_qty').keyup(function() {
                    var r_bprice = parseInt($("#r_bprice").val());
                    var r_qty = parseInt($("#r_qty").val());
                    var totals = parseInt(r_bprice * r_qty) || 0;
                    $("#r_amount").val(totals);
                });
            });
            $(function() {

                $('#submit').click(function() {
                    var prod_id = $("#prod_id").val();
                    var r_qty = $("#r_qty").val();
                    var r_bprice = $("#r_bprice").val();
                    var r_amount = $("#r_amount").val();
                    var remark = $("#remark").val();
                    if (prod_id == "") {
                        Swal.fire({
                            icon: 'warning',
                            title: 'ກະລຸນາປ້ອນລະຫັດສິນຄ້າ',
                            showConfirmButton: false,
                            timer: 1500,
                        });
                    } else if (r_qty == "") {
                        Swal.fire({
                            icon: 'warning',
                            title: 'ກະລຸນາປ້ອນຈຳນວນ',
                            showConfirmButton: false,
                            timer: 1500,
                        });
                    } else {
                        $.get("./insert_receives.php", {
                            prod_id: prod_id,
                            r_qty: r_qty,
                            r_bprice: r_bprice,
                            r_amount: r_amount,
                            remark: remark,
                        }, function(output) {
                            $('.a').html(output);
                        });
                    }
                });
            })
        });
    </script>
</head>

<body>
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-dark text-light text-center ">
                        <h3><span class="text-primary">ຟອມ</span>ບັນທືກຂໍ້ມູນ
                            <span class="text-warning">ສິນຄ້າ</span>
                        </h3>
                    </div>
                    <div class="card-body">
                        <form action="">
                            <div class="row">
                                <div class="form-group text-center">
                                        <label for=""><b>ລະຫັດສິນຄ້າ</b></label>
                                        <input type="text" class="form-control text-center" placeholder="ປ້ອນລະຫັດ" id="prod_id">
                                    </div>
                                <div class="col-md-6">
                                    <div class="form-group mt-3">
                                        <label for=""><b>ຊື່ສິນຄ້າ</b></label>
                                        <input type="text" class="form-control" placeholder="ປ້ອນຊື່ສິນຄ້າ" id="prod_name" readonly>
                                    </div>
                                    <div class="form-group ">
                                        <label for=""><b>ຈຳນວນຮັບເຂົ້າ</b></label>
                                        <input type="number" class="form-control" placeholder="ປ້ອນຈຳນວນນຳເຂົ້າ" id="r_qty">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    
                                    <div class="form-group mt-3">
                                        <label for=""><b>ລາຄາຊື້</b></label>
                                        <input type="number" class="form-control" placeholder="ປ້ອນຈຳນວນນຳເຂົ້າ" id="r_bprice" readonly>
                                    </div>
                                    <div class="form-group mt-3">
                                        <label for=""><b>ເງິນລວມ</b></label>
                                        <input type="text" class="form-control" placeholder="ປ້ອນລາຄານຳເຂົ້າ" id="r_amount" readonly>
                                    </div>
                                </div>
                                <div class="form-group mt-3">
                                    <label for=""><b>ໝາຍເຫດ</b></label>
                                    <textarea name="remark" id="remark" class="form-control" placeholder="ໝາຍເຫດ"></textarea>
                                </div>
                                <div class="form-group text-center mt-3">
                                    <button type="button" class="btn btn-outline-primary " id="submit">
                                        <i class="fas fa-save"></i> ບັນທຶກ
                                    </button>
                                    <button type="button" class="btn btn-outline-danger ">
                                        <i class="fas fa-sync-alt fa-spin"></i> ລ້າງຂໍ້ມູນ
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer">
                        <div class="a"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>