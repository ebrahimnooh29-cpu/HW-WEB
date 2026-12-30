<?php
include "db_product.php"
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>add product</title>
    <link rel="stylesheet" href="style.css">
    <style>
        input,.image_file {
            width: 200px;
            height: 20px;
            display: inline;
            margin: 3px;
        }
        form{
            border: 2px solid;
        }
    </style>
</head>

<body>
    <div style="width:200px;margin-right: 15%;">
            واجهة تعديل منتج
        </div>
    <?php
    update_product();
    ?>
    <script>
        const input=document.getElementById("image");
        const label=document.querySelector(".image_file");
        const def=label.textContent;
        input.addEventListener('change',()=>{
            const file=input.files &&input.files[0];
            label.textContent=file?file.name:def;
        });
    </script>
    <?php
        if(isset($_GET["msg"])){
            if($_GET["msg"]=="not_found"){
                echo "<script>alert('يرجى الدخول من واجهة عرض المنتجات');</script>";
            }
            if($_GET["msg"]=="ok"){
                echo "<script>alert('تم التعديل بنجاح');</script>";
            }
        }
    ?>
</body>
</html>