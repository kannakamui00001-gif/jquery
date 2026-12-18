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
        $search = $_GET['search'];

        $sql = "select c.cate_name , p.prod_id , p.prod_name , p.qty , p.bprice , p.sprice , p.remark from products p , categories c where p.cate_id = c.cate_id and (p.prod_id like '%$search%' or p.prod_name like '%$search%' or c.cate_id like '%$search%' or c.cate_name like '%$search%')";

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