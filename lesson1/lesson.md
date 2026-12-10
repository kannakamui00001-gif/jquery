# **1 jQuery ແມ່ນຫຍັງ ?**
ພາສາ Jquery ແມ່ນ java script library ເຊີ່ງ Jquery ໄດ້ລວມເອົາ Object ແລະ function ຕ່າງໆ  ທີ່ຈຳເປັນມາເກັບໄວ້ໃນຮຸບແບບ library ແລະ ຖືກອອກແບບມາເພື່ອເຮັດໃຫ້ການຮຽນ java script ນັ້ນມີຄວາມສະດວກສະບາຍ ແລະ ງ່າຍຂື້ນ 
- ຈຸດປະສົງຫຼັກຂອງການຮຽນ Jquery ແມ່ນເຮົານຳໃຊ້ໃນການຮັບຂໍ້ມູນຈາກຟອມແລ້ວສົ່ງໄປຫາ PHP ເພື່ອທຳການບັນທຶກຂໍ້ມູນຈາກຟອມ.

# **2 ການດາວໂຫຼດ ແລະ ຕິດຕັ້ງ Jquery**
jQuery ສາມາດ ດາວໂຫຼດໄດ້ຈາກ https://jquery.com/download/

        
##### **+ ວິທີ່ການຕິດຕັ້ງ Jquery** 
ເຮົາຈະນຳເອົາຟາຍ jquery.js ເກັບໄວ້ໃນ folder 
ທີ່ເຮົາຕ້ອງການນຳໃຊ້.

##### **+ ໂຄງສ້າງຂອງ ພາສາ jquery** 

```html
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Document</title>
        <script src="./jquery.js"></script>
           <script>
            // ຂຽນໂຄດ ລະວ່າງນີ້
         </script>
    </head>
    <body>
    
    </body>
</html>
```

# **3 ຮູບແບບການຂຽນ jquery ມີຢູ່ 2 ຮູແບບຄື:**

### **ຮູບແບບທີ່ 1** 

```java
<script>
    $(document).ready(function(){
        // ຂຽນ script ລະຫວ່າງນີ້......
    });
</script>
```

### **ຮູບແບບທີ່ 2** 

```java
<script>
    $(function(){
        // ຂຽນ script ລະຫວ່າງນີ້......
    });
</script>
```

# **4 ຈົ່ງຂຽນ jquery ເພື່ອສະແດງຄຳເວົ້າ hello word !!!! ?**

### **ຄຳສັ່ງທີໃຊ້**

```html
<!DOCTYPE html>
    <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Document</title>
            <script src="./jquery.js"></script>
            <script>
                $(document).ready(function () {
                    document.write("Hello world!!!!");
                }); 
            </script>
        </head>
        <body>
                    
        </body>
</html>
```
# **5 ຮູບແບບຄຳສັ່ງພື້ນຖານຂອງພາສາ jquery** 
    jquery ອອກແບບມາໃຫ້ເລືອກເອົາ HTML element ໝາຍເຖີງ tag ຂອງ html ແລະ ກຳນົດ action ໃຫ້ກັບຕົວເຮົາເລືອກນັ້ນ ເຊີ່ງມີຮູບແບບດັ່ງນີ້ : 
    
        $("selector").action()
        
        $ ເປັນເຄື່ອງໝາຍເຂົ້າເຖີງ jquery 
        selector ຄື່ສ່ວນທີ່ເລືອກ
        action ຄືຕົວກຳນົດ selector ທຳງານ.
        
        - ການເລືອກ tag element 
            $('p')             ເລືອກ tag p ທັງໝົດ
            
        - ການເລືອກ class 
            $('.test')        ເລືອກ tag ທັ້ງໝົດທີ່ເປັນ class test 
        
        - ການເລຶອກ id 
            $('#text')      ເລືອກ tab ທັ້ງໝົດທີ່ເປັນ id ຊື່ວ່າ test 
            
        + ການເລືອກໃນຮູບແບບຕ່າງໆ
    
        - $('*') 	ໝາຍເຖິງການເລືອກທັງໝົດຂອງ element
        - $(this) 	ໝາຍເຖິງເລືອກຂໍ້ມູນໃນ tag ທີ່ນີ້ ເຊັ້ນ button
        - $('p.text') 	ໝາຍເຖິງການລະບຸ ຊື່ແທັກ ພ້ອງກັບຊື່ class
        - $('#new,$new1')	ໝາຍເຖິງການເລຶອກ id ເພື່ອໃຫ້ເຮັດຽວກພ້ອມກັນ 2 ຕົວຂື້ນໄປ


## **ຕົ່ວຢ່າງ 1**

     1 ເຮົາມີຂໍ້ມູນຄື : 

        <h1> MySQL </h1?>
        <h2> PHP </h2>
        <h3> jquery </h3>

    - ຈົ່ງຂຽນ jquery ເພື່ອເຊື່ອງຂໍ້ມູນໃນ tag <h1> ເຮັດແນວໃດ ?

### **ຄຳສັ່ງທີໃຊ້**

```html
    <!DOCTYPE html>
    <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Document</title>
            <script src="./java/jquery.js"></script>
            <script>
                $(document).ready(function () {
                    $('h1').hide() 
                    ;
                });
            </script>
        </head>
        <body>
            <h1>MySQL</h1>
            <h2>PHP</h2>
            <h3>juery</h3>
        </body>
    </html>
```
## **ຕົ່ວຢ່າງ 2**

    2 ເຮົາມີຂໍ້ມູນ

        <h1>test</h1>          
        <button>click here</button>

    - ຈົ່ງຂຽນ jquery ເມື່ອກົດໃສ່ປຸ່ມ click here ແລ້ວໃຫ້ຂໍ້ມູນຢູ່ tag h1 ຫາຍໄປ ?

### **ຄຳສັ່ງທີໃຊ້**
```html
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="./java/jquery.js"></script>
    <script>
        $(document).ready(function () {
            $('button').click(function (e) { 
                $('h1').hide();
                
            });
        });
    </script>
</head>
<body>
    <h1> test </h1>
    <button> click here </button>
</body>
</html>
```
### **ຕົວຢ່າງ 3**

    3 ເຮົາມີຂໍ້ມູນດັ່ງນີ້ :

        <h1>test</h1>
        <p>paragrap 1</p>
        <p>paragrap 2</p>
        <p>paragrap 3</p>
        <button>hide</button>
                
    - ຈົ່ງຂຽນ jquery ເມື່ອກົດປຸ່ມ hid ແລ້ວໃຫ້ຂໍ້ມູນຢູ່ tag p ຫາຍໄປ ?

### **ຄຳສັ່ງທີ່ໃຊ້ **
```html
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="./java/jquery.js"></script>
    <script>
        $(function(){
            $('button').click(function () { 
                $('p').hide();
                
            });
        });

    </script>
</head>
<body>
    <h1>test</h1>
    <p>paragraph 1</p>
    <p>paragraph 2</p>
    <p>paragraph 3</p>
    <button>hide</button>
</body>
</html>
```

## **ຕົວຢ່າງ** 4

4 ເຮົາມີຂໍ້ມູນດັງນີ້ : 

    <h3 class = 'a'>ເຈົ້າເລືອກ ສິແດງ</h3>
    <h3 class = 'b'>ເຈົ້າເລືອກ ຟ້າ</h3>
    <button class = 'red'> ສິແດງ </button>
    <button class = 'blue'> ສິຟ້າ </button>

- ຈົ່ງຂຽນ jquery ດັ່ງນີ້ : 
  - ຊື່ອງຂໍ້ມູນໃນ h3 
  - ຄຮີກໃສ່ປຸ່ມ ສິແດງ ໃຫ້ສະແດງຄຳວ່າ ເຈົ້າເລືອກສິແດງ 
  - ຄິກໃສ່ປຸ່ມ ສີຟ້າ ໃຫ້ສະແດງຄຳວ່າ ເຈົ້າເລືອກສີຟ້າ

### **ຄຳສັ່ງທີ່ໃຊ້**
```html
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="./java/jquery.js"></script>
    <script>
        $(document).ready(function () {
            $('h3').hide();
            $('.red').click(function () { 
                $('.a').show();
                $('.b').hide();
                
            });
            $('.blue').click(function () { 
                $('.b').show();
                $('.a').hide();            
            });
        });
    </script>
</head>
<body>
    <h3 class="a">ເຈົ້າເລືອກ ສິແດງ</h3>
    <h3 class="b">ເຈົ້າເລືອກ ສິຟ້າ</h3>
    <button class="red">ສິແດງ</button>
    <button class="blue">ສິຟ້າ</button>
</body>
</html>
```

## **ຕົວຢາງ 5**
ເຮົາມີຂໍ້ມູນດັ້ງນີ້ 

    <h1>ມື້ນີ້ຜົນຕົກຂ້ອຍຈະນອນ</h1>
    <button type="button" class="btn btn_red">ສີແດງ</button>
    <button type="button" class="btn btn_blue">ສີຟ້າ</button>
    <button type="button" class="btn btn_yellow">ສີເຫຼືອງ</button>

- ຈົ່ງຂຽນ jquery ດັ່ງນີ້ 
- ຖ້າຫາກວ່າຄຮີກໃຊ່ປຸ່ມ ສີແດງ ແລ້ວໃຫ້ສະແດງຄຳວ່າ ມື່ນີ້ຝົກຕົກຂ້ອຍຈະນອນ ໃຫ້ເປັນສິແດງ
- ຖ້າຫາກວ່າຄຮີກໃຊ່ປຸ່ມ ສີຟ້າ ແລ້ວໃຫ້ສະແດງຄຳວ່າ ມື່ນີ້ຝົກຕົກຂ້ອຍຈະນອນ ໃຫ້ເປັນສິຟ້າ
- ຖ້າຫາກວ່າຄຮີກໃຊ່ປຸ່ມ ສີເຫຼືອງ ແລ້ວໃຫ້ສະແດງຄຳວ່າ ມື່ນີ້ຝົກຕົກຂ້ອຍຈະນອນ ໃຫ້ເປັນສີເຫຼືອງ

### **ຄຳສັ່ງທີ່ໃຊ້**

```html
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="./java/jquery.js"></script>
    <script>
        $(document).ready(function () {
            $('.btn_red').click(function () { 
                $('h1').css("color" , "red");
            });
            $('.btn_blue').click(function () { 
                $('h1').css("color" , "blue");
            });
            $('.btn_yellow').click(function () { 
                $('h1').css("color" , "yellow");
            });
        });
    </script>
</head>
<body>
    <h1>ມື່ນີ້ຝົນຕົກຂ້ອຍຈະນອນ</h1>
    <button type="button" class="btn btn_red">ສິແດງ</button>
    <button type="button" class="btn btn_blue">ສິຟ້າ</button>
    <button type="button" class="btn btn_yellow">ສິເຫຼືອງ</button>
</body>
</html>
```