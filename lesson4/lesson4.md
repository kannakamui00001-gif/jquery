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
## **2 ຈົ່ງສ້າງຕາຕະລາງເພື່ອເກັບກຳຂໍ້ມູນຂອງປະເພດສິນຄ້າຊື່ວ່າ  create ຊື່ວ່າ categoies (ໃຫ້ຮອງຮັບພາສາລາວ) ເຊີ່ງມີຂໍ້ມູນດັ່ງນີ້ :**

### **ໂດຍມີຂໍ້ມນດັ່ງນີ້ :** 
+ cate_id ລະຫັດປະເພດສິນຄ້າ PK (ກຳນົດໃຫ້ເປັນ key ຫຼັກເພື່ອໃ້ຊໃນການເຊື່ອມໂຍງ)
+ cate_name  ຊື່ປະເພດສິຄ້າ
+ remark ໝາຍເຫດ

### **ຄຳສັ່ງທີ່ໃຊ້ :** 

```sql
create table categories ( cate_id int auto_increment primary key , cate_name varchar(30) not null , remark varchar(30) not null) default charset = utf8;
```
## **3 ຈົ່ງສ້າງ folder ຊື່ວ່າ stock ຫຼັງຈາກນັ້ນໃຫ້ສ້າງ file ຊື່ວ່າ connect.php ເພື່ມເຊື່ອມໂຍງກັບຖານຂໍ້ມູນ db_stock**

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
## **4 ຈົ່ງສ້າງຟອມ (form_categories.php) ເພື່ອໃຊ້ໃນການປ້ອນຂໍ້ມູນ ໃຫ້ນຳໃຊ້ bootstrap ເພື່ອໃຫ້ແບບຟອມຮອງຮັບທຸກໆອຸປະກອນແລະໃຫ້ນຳໃຊ້ jquery ເພື່ອສົ່ງຂໍ້ມູນໄປຫາຟາມທີ່ຮັບ**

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
## **3 ຈົ່ງສ້າງຟາຍລາຍງານ (insert_categories.php) ເພື່ອຮັບເອົາຂໍ້ມູນຈາກຟອມ ຫຼັງຈາກນັ້ນໃຫ້ບັນທຶກເຂົ້າໄປໃນຕາຕະລາງ ໂດຍມີເງື່ອນໄຂວ່າ ຖ້າຫາກວ່າ ສິນຄ້າປະເພດໃດ ທີ່ມີຢູ່ແລ້ວແມ່ນບໍ່ໃຫ້ບັນທຶກເຂົ້າໄປອີກ**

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
## **4 ຈົ່ງສ້າງ ຟາຍລາຍງານ (select_categories.php) ເພື່ອດືງເອົາຂໍ້ມູນຈາກຕາຕະລາງ categories ໃນຖາມຂໍ້ມູນອອກມາສະແດງຜົນໃນໜ້າ web alication ພ້ອມທັງແກ້ໄຂ ແລະ ລົບຂໍ້ມູນໄດ້**

### **ຄຳສັ່ງທີ່ໃຊ້ :**

## **5 ຈົ່ງສ້າງຕາຕະລາງ ເພື່ອເກັບກຳຂໍ້ມູນສິນຄ້ານຳເຂົ້າ ຊື່ວ່າ receiveis (ໃຫ້ຮອງຮັບພາສາລາວ) ມີຂໍ້ມູນດັ່ງນີ້**

- r_id ລະຫັດສິນຄ້ານຳເເຂົ້າ PK

<br>

- prod_id ລະຫັດຂໍ້ມູນສິນຄ້າ FK
<br>

- r_qty ຈຳນວນນຳເຂົ້າ
<br>

- r_bprice ລາຄານຳເຂົ້າ
<br>

- r_amount ລວມເປັນເງິນ
<br>

- r_date ວັນທີເດືອນປີນຳເຂົ້າ
<br>

- r_time ເວລານຳເຂົ້າ
<br>

- remark ໝາຍເຫດ
<br>

### **ຄຳສັ່ງທີ່ໃຊ້ :**

create table receives ( r_id int auto_increment primary key , prod_id varchar(30) not null , foreign key (prod_id) references products(prod_id) , r_qty int not null , r_bprice decimal(12,2) not null , r_amount decimal(12,2) not null , r_date date not null , r_time time not null , remark varchar(30) not null)default charset = utf8;

- ຕາຕະລາງ receives ຈະເຊື່ອມກັບຕາຕະລາງ products ດ້ວຍ feild prod_id ເພື່ອໃຫ້ຮູ້ວ່າສິນຄ້ານຳເຂົ້າມາແມ່ນສິນຄ້າຫຍັງແດ່

## 5.1 ຈົ່ງສ້າງຟອມ (form_receives.php) ເພື່ອໃຊ້ໃນການບປ້ອນຂໍ້ມູນຈາກຟອມແລ້ວນຳມາບັນທຶກລົງໃນຕາຕະລາງ receives ໂດຍມີເງື່ອນໄຂວ່າ ທຸກຄັ້ງທີ່ບັນທຶກເຂົ້າໄປນັ້ນ ຕ້ອງໃຫ້ຈຳນວນສິນຄ້າ ຢູ່ໃນຕາຕະລາງ products ເພື່ອຂື້ນຕາມຈຳນວນທີ່ເຮົາບັນທຶກເຂົ້າໄປນັ້ນ

### **ຄຳສັ່ງທີ່ໃຊ້ :**

## 5.2 ຫຼັງຈາກນັ້ນໃຫ້ສ້າງ form ລາຍງານຂ້ໍມູນຊື່ວ່າ (select_receives.php) ເພື່ອດຶ່ງຂໍ້ມູນຈາກຕາຕະລາງ receives ໃນຖານຂໍ້ມູນອອກມາສະແດງຜົນໃນໜ້າ web application ພ້ອມທັງໃຫ້ສາມາດແກ້ໄຂ ແລະ ລົບຂໍ້ມູນໄດ້.accordion

### **ຄຳສັ່ງທີ່ໃຊ້ ເຮັດ select :**

### **ຄຳສັ່ງທີ່ໃຊ້ ເຮັດ update :**

### **ຄຳສັ່ງທີ່ໃຊ້ ເຮັດ delete :**