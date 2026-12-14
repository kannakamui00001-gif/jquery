<?php
$room_id = $_GET['room_id'];
$room_name = $_GET['room_name'];
$price = $_GET['price'];
$status = $_GET['status'];

echo "ລະຫັດຫ້ອງ : $room_id <br>";
echo "ປະເພດຫ້ອງ : $room_name <br>";
echo "ລາຄາຫ້ອງ : $price <br>";
echo "ສະຖານະຫ້ອງ : $status <br>";
?>