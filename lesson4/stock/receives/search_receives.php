<?php

include('../connect.php');
/**
 * @var mysqli $conn
 */
$date1 = $_GET['date1'] ?? "";
$date2 = $_GET['date2'] ?? "";
$sql = mysqli_query($conn, "select r.r_id,p.prod_id,p.prod_name,r.r_qty,r.r_bprice,
r.r_date,r.r_time,r.r_amount,r.remark from receives as r,products as p 
where r.prod_id=p.prod_id and r_date between '$date1' and '$date2' order by r.r_id desc");
$selelct = mysqli_query($conn, "select sum(r_amount)from receives where r_date between '$date1' and '$date2' ");
$r_amount = mysqli_fetch_array($selelct);
?>
<p class=" text-center">ລາຍງານຂໍ້ມູນການນຳເຂົ້າສິນຄ້າລະວ່າງວັນທີ <?= $date1 ?> ຫາ <?= $date2 ?> ລວມເປັນເງິນທັງໝົດ:
    <button class="btn btn-info"><?php echo number_format($r_amount['sum(r_amount)']); ?> ກີບ</button>
</p>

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
    $a = 1;
    while ($row = mysqli_fetch_array($sql)) {

    ?>
        <td><?php echo $a; ?></td>
        <td><?php echo $row['prod_id']; ?></td>
        <td><?php echo $row['prod_name']; ?></td>
        <td><?php echo $row['r_qty']; ?></td>
        <td><?php echo number_format($row['r_bprice'], 0) . " ກິບ"; ?></td>
        <td><?php echo number_format($row['r_amount'], 0) . " ກິບ"; ?></td>
        <td><?php echo $row['r_date'] . " " . $row['r_time'];  ?></td>
        <td><?php echo $row['remark']; ?></td>
        </tr>
    <?php
        $a++;
    };
    ?>
</table>
