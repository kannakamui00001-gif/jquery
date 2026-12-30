# ບົບທີ່ 4 Jquery + PHP + MySQL ໃນການພັດທະນາລະບົດສ້າງສິນຄ້າ (ຂະໜາດນ້ອຍ)

ໃນບົບນີ້ ເຮົາຈະໄດ້ຮຽນກ່ຽວກັບການພັດທະນາລະລົບຊອບແວ ໂດຍນຳໃຊ້ບົດຮຽນທີ່ໄດ້ຮຽນມາເຊີ່ງຫຼັກໆແມ່ນພາສາ Jquery , ພາສາ PHP , ນຳໃຊ້ພາສາ SQL ເພື່ອບໍລິຫານຈັການກັບຖານຂໍ້ມູນ MySQL ນອກນັ້ນ , ຍັງມີພາສາ HTML , CSS ແລະ ອື່ນໆ... ໃນລະບົບບໍລິຫານສ້າງສິນຄ້າທີ່ເຮົາຈະພັດທະນານັ້ນ ທັງໝົດມີ 8 ຕາຕະລາງ : <br> <br>
1 ຕາຕະລາງປະເພດສິນຄ້າ (categories) <br> 
2 ຕາຕະລາງຂໍ້ມູນສິນຄ້າ (products) <br>
3 ຕາຕະລາງນຳເຂົ້າສິນຄ້າ (recieves) <br>
4 ຕາຕະລາງສົ່ງອອກສິນຄ້າ (orders) <br>
5 ຕາຕະລາງ ແຂວງ (provinces) <br>
6 ຕາຕະລາງ ເມືອງ (districts) <br>
7 ຕາຕະລາງ ບ້ານ (villages) <br>
8 ຕາະຕລາງ ຜູ້ນຳໃຊ້ (user) <br>

ເຊີ່ງໃນແຕ່ລະຕາຕະລາງ ເຮົາຈະສ້າງແບບຟອມ ເພື່ອບັນທຶກຂໍ້ມູນ ແລະ ສ້າງ ຟາຍລາຍງານຕ່າງໆເພື່ອຕອບສະໜອງກັບຄວາມຕ້ອງການຂອງຜູ້ຊົມໃຊ້ 

## **1 ຈົ່ງສ້າງຖານຂໍ້ມູນຊື່ວ່າ db_stock ໃຫ້ຮອງຮັບພາສາາລາວ**

### **ຄຳສັ່ງທີ່ໃຊ້ :**

```sql
create database db_stock character set utf8 collate utf8_general_ci;
```

## **2. ຈົ່ງສ້າງ folder ຊື່ວ່າ stock ຫຼັງຈາກນັ້ນໃຫ້ສ້າງ file ຊື່ວ່າ connect.php ເພື່ມເຊື່ອມໂຍງກັບຖານຂໍ້ມູນ db_stock**

### **ຄຳສັ່ງທີ່ໃຊ້ :**

```php
<?php 

$localhost = "localhost";
$user = "root";
$passworld = "";
$database = "db_stock";

$conn = mysqli_connect($localhost , $user , $passworld , $database);
mysqli_set_charset($conn , "utf8");

?>
```

## **3 ສ່ວນຂອງ products**

### **1). ຈົ່ງສ້າງຕາຕະລາງເພື່ອເກັບກຳຂໍ້ມູນຂອງປະເພດສິນຄ້າຊື່ວ່າ categoies (ໃຫ້ຮອງຮັບພາສາລາວ) ເຊີ່ງມີຂໍ້ມູນດັ່ງນີ້ :**

### **ໂດຍມີຂໍ້ມນດັ່ງນີ້ :** 
+ cate_id ລະຫັດປະເພດສິນຄ້າ PK (ກຳນົດໃຫ້ເປັນ key ຫຼັກເພື່ອໃ້ຊໃນການເຊື່ອມໂຍງ)
+ cate_name  ຊື່ປະເພດສິຄ້າ
+ remark ໝາຍເຫດ

### **ຄຳສັ່ງທີ່ໃຊ້ :** 

```sql
create table categories ( cate_id int auto_increment primary key , cate_name varchar(30) not null , remark varchar(30) not null) default charset = utf8;
```
### **2). ຈົ່ງສ້າງຟອມ (form_categories.php) ເພື່ອໃຊ້ໃນການປ້ອນຂໍ້ມູນ ໃຫ້ນຳໃຊ້ bootstrap ເພື່ອໃຫ້ແບບຟອມຮອງຮັບທຸກໆອຸປະກອນແລະໃຫ້ນຳໃຊ້ jquery ເພື່ອສົ່ງຂໍ້ມູນໄປຫາຟາມທີ່ຮັບ**

### **ຄຳສັ່ງທີ່ໃຊ້ :**
```php
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="./fontawesome-free-7.3.1-web/css/all.min.css">
    <script src="./java/jquery.js"></script>
    <script src="./java/alert.js"></script>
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
```
### **3) ຈົ່ງສ້າງຟາຍລາຍງານ (insert_categories.php) ເພື່ອຮັບເອົາຂໍ້ມູນຈາກຟອມ ຫຼັງຈາກນັ້ນໃຫ້ບັນທຶກເຂົ້າໄປໃນຕາຕະລາງ ໂດຍມີເງື່ອນໄຂວ່າ ຖ້າຫາກວ່າ ສິນຄ້າປະເພດໃດ ທີ່ມີຢູ່ແລ້ວແມ່ນບໍ່ໃຫ້ບັນທຶກເຂົ້າໄປອີກ**

### **ຄຳສັ່ງທີ່ໃຊ້ :**
```php
<script src="../java/alert.js"></script>

<?php

include('./connect.php');
/** @var mysqli $conn*/
$cate_name = $_GET['cate_name'];
$remark = $_GET['remark'];

$select = mysqli_query($conn, "select * from categories where cate_name = '$cate_name'");
$check = mysqli_num_rows($select);
if ($check <> 0) {
    echo "
    <script>
        swal.fire({
        
        icon : 'error',
        text : 'ປະເພດສິນຄ້ານີ້ມີແລ້ວ'

        });
    </script>
    
    ";
} else {
    $insert = mysqli_query($conn, "insert into categories set cate_name = '$cate_name' , remark = '$remark';");
    if ($insert) {
        echo "
    <script>
        swal.fire({
        icon : 'success',
        text : 'ບັນທຶກສຳເລັດ'

        });
    </script>
    
    ";
    } else {
        echo "ບັນທຶກລົ້ມເຫຼວ";
    }
}

```
### **4). ຈົ່ງສ້າງ ຟາຍລາຍງານ (select_categories.php) ເພື່ອດືງເອົາຂໍ້ມູນຈາກຕາຕະລາງ categories ໃນຖາມຂໍ້ມູນອອກມາສະແດງຜົນໃນໜ້າ web alication ພ້ອມທັງແກ້ໄຂ ແລະ ລົບຂໍ້ມູນໄດ້**

### **ຄຳສັ່ງທີ່ໃຊ້ SELECT:**
```php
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
```
### **ຄຳສັ່ງທີ່ໃຊ້ DELETE :**
```php
<script src="../java/alert.js"></script>
<?php
include('../connect.php');
/**
 * @var mysqli $conn
 */
$prod_id = $_GET['prod_id'];

$delete = mysqli_query($conn ,
"delete from products where prod_id = '$prod_id'"
);

if ($delete) {
    echo "
    <script>
            location = './select_products.php'
    </script>
    ";
} else {
    echo "
    ລົບຂໍ້ມູນບໍ່ສຳເັລດ
    ";
}
?>
```
### **ຄຳສັ່ງທີ່ໃຊ້ UPDATE :**

### **ສຳລັບ ການເຮັດ update ແມ່ນຈະໃຊ້ 2 file ຄື update_products ກັບ save_products**

#### **ຄຳສັ່ງທີ່ໃຊໃນ file update_products**
```php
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
                } else {
                    $.get('./save_products.php', {
                            prod_id: prod_id,
                            cate_id: cate_id,
                            prod_name: prod_name,
                            qty: qty,
                            bprice: bprice,
                            sprice: sprice,
                            remark: remark
                        },
                        function(output) {
                            $('.show').html(output);
                        }
                    )
                }
            });
        });
    </script>
</head>

<body style="background-color: salmon; ">
    <?php
    include('../connect.php');
    /**
     * @var mysqli $conn
     */
    $prod_id = $_GET['prod_id'];
    $sql = "select c.cate_name , c.cate_id , p.prod_id , p.prod_name , p.qty , p.bprice , p.sprice , p.remark from products p , categories c where p.cate_id = c.cate_id and prod_id = '$prod_id'";
    $select = mysqli_query($conn, $sql);

    $data = mysqli_fetch_array($select)


    ?>
    <div class=" container-fluid py-5 ">
        <div class="row">
            <div class=" col-md-4"></div>
            <div class=" col-md-4">
                <div class=" border-0 card shadow rounded-4 overflow-hidden">
                    <div class="card-header bg-warning">
                        <h2 class=" text-center">ຟອມແກ້ໄຂຂໍ້ມູນ</h2>
                    </div>
                    <div class=" border-0 card-body">
                        <form action="" onsubmit=" return false">
                            <div class=" row">
                                <div class=" col-md-6">
                                    <label for="" class=" fw-medium mt-3 form-label">ລະຫັດສິນຄ້າ</label>
                                    <input type="number" name="prod_id" id="" class=" prod_id form-control" value="<?php echo $data['prod_id']; ?>" readonly>
                                    <label for="" class=" fw-medium mt-3 form-label">ປະເພດສິນຄ້າ</label>
                                    <select name="cate_id" id="" class="cate_id form-select">
                                        <option value="<?php echo $data['cate_id']; ?>"><?php echo $data['cate_name']; ?></option>
                                        <?php
                                        $sql = "select * from categories";
                                        $select = mysqli_query($conn, $sql);
                                        while($row = mysqli_fetch_array($select)){

                                        
                                        ?>
                                        <option value="<?php echo $row['cate_id']; ?>"><?php echo $row['cate_name']; ?></option>
                                        <?php }; ?>
                                    </select>
                                    <label for="" class=" fw-medium mt-3 form-label">ຊື່ສິນຄ້າ</label>
                                    <input type="text" name="prod_name" id="" class=" prod_name form-control" value="<?php echo $data['prod_name']; ?>">
                                </div>
                                <div class=" col-md-6">
                                    <label for="" class=" fw-medium mt-3 form-label">ຈຳນວນ</label>
                                    <input type="number" name="qty" id="" class=" qty form-control" value="<?php echo $data['qty']; ?>">
                                    <label for="" class=" fw-medium mt-3 form-label">ລາຄາຊື້</label>
                                    <input type="number" name="bprice" id="" class=" bprice form-control" value="<?php echo $data['bprice']; ?>">
                                    <label for="" class=" fw-medium mt-3 form-label">ລາຄາຂາຍ</label>
                                    <input type="number" name="sprice" id="" class=" sprice form-control" value="<?php echo $data['sprice']; ?>">
                                </div>
                            </div>
                            <label for="" class=" fw-medium mt-3 form-label">ຄວາມຄິດເຫັນ</label>
                            <textarea name="remark" id="" class="remark form-control"><?php echo $data['remark']; ?></textarea>
                            <div class=" py-3 d-flex justify-content-center gap-3">
                                <a href="./select_products.php" class=" btn btn-outline-primary" role="button"><i class=" fas fa-arrow-circle-left   me-1 "></i>ເກັບຄືນ</a>
                                <button type="button" class=" btn btn-warning send"><i class=" fas fa-pen me-1 "></i>ແກ້ໄຂ</button>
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
```
#### **ຄຳສັ່ງທີ່ໃຊໃນ file save_products**
```php
<?php

include('../connect.php');
/**
 * @var mysqli $conn
 */
$cate_id = $_GET['cate_id'];
$prod_id = $_GET['prod_id'];
$qty = $_GET['qty'];
$prod_name = $_GET['prod_name'];
$bprice = $_GET['bprice'];
$sprice = $_GET['sprice'];
$remark = $_GET['remark'];

$sql = "update products set 
cate_id = '$cate_id',
prod_name = '$prod_name',
qty = '$qty',
bprice = '$bprice',
sprice = '$sprice',
remark = '$remark'
where prod_id = '$prod_id'
";
$insert = mysqli_query($conn, $sql);

if (!$insert) {
    echo "
    <script>
        Swal.fire({
            icon: 'error',
            title: 'ບໍ່ສາມາດແກ້ໄຂຂໍ້ມູນໄດ້',
            width: '300px'
        }).then(function(r){
            if(r.isConfirmed){
            location = './form_products.php'
            }
        })
    </script>
    ";
} else {
    echo "
    <script>
        Swal.fire({
            icon: 'success',
            title: 'ແກ້ໄຂຂໍ້ມູນສຳເລັດ',
            width: '300px'
        }).then(function(r){
            if(r.isConfirmed){
            location = './select_products.php'
            }
        })
    </script>
    ";
}
```
## **4 ຈົ່ງສ້າງຕາຕະລາງ ເພື່ອເກັບກຳຂໍ້ມູນສິນຄ້ານຳເຂົ້າ ຊື່ວ່າ receiveis (ໃຫ້ຮອງຮັບພາສາລາວ) ມີຂໍ້ມູນດັ່ງນີ້**

- r_id ລະຫັດສິນຄ້ານຳເເຂົ້າ PK
- prod_id ລະຫັດຂໍ້ມູນສິນຄ້າ FK
- r_qty ຈຳນວນນຳເຂົ້າ
- r_bprice ລາຄານຳເຂົ້າ
- r_amount ລວມເປັນເງິນ
- r_date ວັນທີເດືອນປີນຳເຂົ້າ
- r_time ເວລານຳເຂົ້າ
- remark ໝາຍເຫດ

### **ຄຳສັ່ງທີ່ໃຊ້ :**

```sql
create table receives ( r_id int auto_increment primary key , prod_id varchar(30) not null , foreign key (prod_id) references products(prod_id) , r_qty int not null , r_bprice decimal(12,2) not null , r_amount decimal(12,2) not null , r_date date not null , r_time time not null , remark varchar(30) not null)default charset = utf8;
```

- ຕາຕະລາງ receives ຈະເຊື່ອມກັບຕາຕະລາງ products ດ້ວຍ feild prod_id ເພື່ອໃຫ້ຮູ້ວ່າສິນຄ້ານຳເຂົ້າມາແມ່ນສິນຄ້າຫຍັງແດ່

### 1). ຈົ່ງສ້າງຟອມ (form_receives.php) ເພື່ອໃຊ້ໃນການບປ້ອນຂໍ້ມູນຈາກຟອມແລ້ວນຳມາບັນທຶກລົງໃນຕາຕະລາງ receives ໂດຍມີເງື່ອນໄຂວ່າ ທຸກຄັ້ງທີ່ບັນທຶກເຂົ້າໄປນັ້ນ ຕ້ອງໃຫ້ຈຳນວນສິນຄ້າ ຢູ່ໃນຕາຕະລາງ products ເພື່ອຂື້ນຕາມຈຳນວນທີ່ເຮົາບັນທຶກເຂົ້າໄປນັ້ນ

### **ຄຳສັ່ງທີ່ໃຊ້ :**

### 2). ຫຼັງຈາກນັ້ນໃຫ້ສ້າງ form ລາຍງານຂ້ໍມູນຊື່ວ່າ (select_receives.php) ເພື່ອດຶ່ງຂໍ້ມູນຈາກຕາຕະລາງ receives ໃນຖານຂໍ້ມູນອອກມາສະແດງຜົນໃນໜ້າ web application ພ້ອມທັງໃຫ້ສາມາດແກ້ໄຂ ແລະ ລົບຂໍ້ມູນໄດ້.accordion

### **ຄຳສັ່ງທີ່ໃຊ້ ເຮັດ select :**

### **ຄຳສັ່ງທີ່ໃຊ້ ເຮັດ update :**

### **ຄຳສັ່ງທີ່ໃຊ້ ເຮັດ delete :**

## 5 ສ່ວນຂອງ orders 

### 1). ຈົ່ງສ້າງຕາຕະລາງ ເພື່ອເກັບກຳຂໍ້ມູນການຂາຍສິນຄ້າອອກຊື່ວ່າ : order (ໃຫ້ຊັບພອດພາສາ ລາວ)

### ມີຂໍ້ມູນດັ່ງນີ້ : 

- o_id ລະຫັດສິນຄ້າຂາຍອອກ PK  <br>
- bill_no   ເລກທີ່ໃບບິນ <br>
- o_qty     ຈຳນວນ <br>
- o_sprice  ລາຄາຂາຍ <br>
- o_amount  ເງິນລວມ <br>
- o_date ວັນທີ່ເດືອນປີຂາຍ <br>
- o_time ເວລາຂາຍ <br>
- bill_status ສະຖານະບິນ <br>
- remark ໝາຍເຫດ <br>
  
### ຄຳສັ່ງທີ່ໃຊ້ :  

```sql
create table receives ( r_id int auto_increment primary key , prod_id varchar(30) not null , foreign key (prod_id) references products(prod_id) , r_qty int not null , r_bprice decimal(12,2) not null , r_amount decimal(12,2) not null , r_date date not null , r_time time not null , remark varchar(30) not null)default charset = utf8;
```

create table orders ( o_id int(30) auto_increment primary key , bill_on int(30) not null , prod_id varchar(30) not null , foreign key (prod_id) references products(prod_id) , o_qty int(30) not null , o_sprice decimal(12,2) not null , o_amount decimal(12,2) not null , o_date date not null , o_time time not null , bill_status varchar(30) not null , reamrk varchar(30) not null)default charset = utf8;

#### ໝາຍເຫດ : ຕາຕະລາງ ຈະເຊື່ອມໂຍງກັບຕາຕະລາງ products ດ້ວຍ feild prod_id ເພື່ອໃຫ້ຮູ້ວ່າສິນຄ້າທີ່ຂາຍອອກນັ້ນມີສິນຄ້າຫຍັງແດ່?

### 2). ຈົ່ງສ້າງ form_orders.php ທຸກຄັ້ງທີ່ບັນທຶກຂໍ້ມູນຕ້ອງສາມາດອອກໃບບິນໄດ້

### ຄຳສັ່ງທີ່ໃຊ້ :

### 3). ຈົ່ງສ້າງ file ຮັບ insert_orders.php ເພື່ອບັນທຶກຂໍ້ມູນ ໂດຍມີເງື່ອນໄຂດັ່ງນີ້:

- ທຸກຄັ້ງທີ່ຂາຍສິນຄ້າອອກຕ້ອງໃຫ້ຈຳນວນສິນຄ້າໃນຕາຕະລາງ products ນັ້ນຫຼຸດຈຳນວນລົງຕາມທີ່ຂາຍອອກ

### ຄຳສັ່ງທີ່ໃຊ້ : 

### 4). ຈົ່ງສ້າງ file ລາຍງານຂໍ້ມູນ select_orders.php ເພື່ອດຶງເອົາຂໍ້ມູນຈາກຕາຕະລາງ orders ໃນຖານຂໍ້ມູນເພື່ອເອົາມາສະແດງໃນໜ໊າ web application ແລ້ວໃຫ້ສາມາດຊອກຫາວັນທີ່ຂາຍ ແລະ ວັນທີ່ຍຸດຂາຍ ຄືກັບຕາຕະລາງ receives 

### ຄຳສັ່ງທີ່ໃຊ້ : 