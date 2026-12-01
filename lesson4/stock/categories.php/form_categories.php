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
                var cate_name = $('.cate_name').val();
                var remark = $('.remark').val();
                if (!cate_name) {
                    swal.fire({
                        icon: 'error',
                        title: 'ບັນທຶກຂໍ້ມູນບໍ່ສຳເລັດ',
                        text: 'ກະລຸນາປ້ອນ ປະເພດສິນຄ້າ',
                        confirmButtonText: 'OK',
                        width: '350px'
                    })
                } else {
                    $.get("insert_categories.php", {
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

<body class=" container-fluid py-5" style="background-color: #4b4848;">
    <div class="row">
        <div class=" col-md-4"></div>
        <div class=" col-md-4 ">
            <div class=" card text-white">
                <div class=" card-header bg-info text-white">
                    <h2 class=" text-center">ຟອມປ້ອນຂໍ້ມູນ</h2>
                </div>
        
                <div class=" card-body" style="background-color: #7ea6e0;">
                    <form action="">
                        <label for="" class=" mt-3 form-label"> ປະເພດ </label>
                        <input type="text" name="cate_name" id="" class="cate_name form-control" placeholder="ກະບຸນາປ້ອນປະເພດ">
                        <label for="" class=" mt-3 form-label"> ຄວາມຄິດເຫັນ </label>
                        <textarea name="remark" id="" class="remark form-control" placeholder="ກະບຸນາປ້ອນ ຄວາມຄິດເຫັນ"></textarea>
                        <div class=" mt-3 text-center ">
                            <button type="button" class=" btn btn-primary send"><i class=" fas fa-paper-plane"></i>ສົ່ງຂໍ້ມູນ</button>
                            <button type="button" class=" btn btn-warning reset"><i class=" fas fa-trash"></i>ລ້າງຂໍ້ມູນ</button>
                        </div>
                    </form>
                </div>
                <div class=" card-footer" style="background-color: #5a769f;">
                    <h2 class="text-center">ລາຍງານຂໍ້ມູນ</h2>
                    <div class="show"></div>
                </div>

            </div>
        </div>
    </div>
    </div>

</body>

</html>