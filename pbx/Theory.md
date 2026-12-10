# 1. jquery  ແມ່ນຫຍັງ? 
   ##### ຕອບ : ພາສາ Jquery ແມ່ນ java script library ເຊີ່ງ jquery ໄດ້ລວມເອົາ Object ແລະ function ຕ່າງໆ ທີ່ຈຳເປັນມາເກັບໄວໃນຮູບແບບ library ແລະ ຖືກອອກແບບມາເພື່ອເຮັດໃຫ້ການຮຽນ java ນັ້ນມີ ຄວາມສະດວກ ແລະ ງ່າຍຂື້ນ 

   ##### - ຈຸປະສົງຂອງການຮຽນ jquery ແມ່ນເຮົານຳໃຊ້ການຮັບຂໍ້ມູນຈາກ form ສົ່ງໄປຫາ PHP ເພື່ອທຳການບັນທຶກຂໍ້ມູນຈາກຟອມ.
<br>

# 2. ຈົ່ງບອກວິທີການດາວໂຫຼດ ແລະ ຕິດຕັ້ງ  jQuery ວ່າມີຂັນຕ່ອນການເຮັດແນວໃດ?
    ຕອບ : 
    - jquery ສາມາດ ດາວໂຫຫຼດໄດ້ຈາກ https://jquery.com/download
    - ເຮົາຈະນຳເອົາ file jquery.js ເກັບໄວ້ໃນ folder ທີ່ເຮົາຕ້ອງການນຳໃຊ້.
<br>

# 3. ຈົ່ງຂຽນໂຄງສ້າງຂອງ jQuery ເຮັດແນວໃດ?
    ຕອບ :​ 
```html
<html>
    <head>
        <script src="jquery.js"></script>
        <script>
            // ຂຽນໂຄດຢູ່ ລະວ່າງນີ້
        </script>
        </head>
        <body>
        </body>
    </html>
```
<br>

# 4. ຮູບແບບການຂຽນ  jQuery ມີຈັກຮູບແບບ ຄື ຮູບແບບໃດແດ່?
    ຕອບ : ການຮຽນ Jquery ມີ 2 ຮູບແບບຄື : 

   - ຮູບແບບທີ່ 1 :
```java
<script>
    $(document).ready(function(){
        // ຂຽນ script ຢູ່ລະຫວ່າງນີ້ .....
    });
</script>
```
<br>

   - ຮູບແບບທີ່ 2 :
```java
<script>
    $(function(){
        // ຂຽນ script ຢູ່ລະຫວ່າງນີ້ ....
    });
</script>
```
