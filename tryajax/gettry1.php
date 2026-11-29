<?php
$fname = $_GET['fname'];
$lname = $_GET['lname'];
$gender = $_GET['gender'];
$dob = $_GET['dob'];
$dis = $_GET['dis'];
$dis = $_GET['dis'];
$vill = $_GET['vill'];
$pro = $_GET['pro'];
$contact = $_GET['contact'];
?>
<form action="">
    <label for="" class=" mt-3 form-label">ຊື່</label>
    <input type="text" name="fname" id="" class="fname form-control" value="<?php echo $fname ?>" readonly >
    <label for="" class=" mt-3 form-label">ນາມສະກຸມ</label>
    <input type="text" name="lname" id="" class="lname form-control" value="<?php echo $lname ?>" readonly >
    <label for="" class=" mt-3 form-label">ເພດ : </label>
    <input type="text" name="gender" id="" class="gender form-control" value="<?php echo $gender ?>" readonly >
    <label for="" class=" mt-3 form-label"> ວັນເດືອນປີເກິດ </label>
    <input type="text" name="dob" id="" class="dob form-control" value="<?php echo $dob ?>" readonly >
    <label for="" class=" mt-3 form-label">ບ້ານ</label>
    <input type="text" name="vill" id="" class="vill form-control" value="<?php echo $vill ?>" readonly >
    <label for="" class=" mt-3 form-label">ເມືອງ</label>
    <input type="text" name="dis" id="" class="dis form-control" value="<?php echo $dis ?>" readonly >
    <label for="" class=" mt-3 form-label">ແຂວງ</label>
    <input type="text" name="pro" id="" class="pro form-control" value="<?php echo $pro ?>" readonly >
    <label for="" class=" mt-3 form-label">ຂໍ້ມູນຕິດຕໍ່</label>
    <textarea name="contact" id="" class="contact form-control mb-5" placeholder="ປ້ອນຂໍ້ມູນຕິດຕໍ່ "><?php echo $contact ?></textarea>
</form>