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
            واجهة اضافة منتج
        </div>
    <form action="db_product.php" method="post" enctype="multipart/form-data">
        <input type="hidden" value="insert_product" name="type">
        <table>
            <tr>
                <td>
                    <label for="">اسم المنتج</label>
                </td>
                <td>
                    <input type="text" name="name_product" required><br>
                </td>
            </tr>
            <tr>
                <td>
                    <label for="">سعر المنتج</label>
                </td>
                <td>
                    <input type="number" step="any" name="price_product" required><br>
                </td>
            <tr>
                <td>
                    <label for="">كوبون الخصم</label>
                </td>
                <td>

                    <input type="number" step="any" name="coupon_product" required><br>
                </td>
                <tr>
                    <td>
                <label for="">صورة المنتج</label>
                    </td>
                    <td>
                        <label for="image" class="image_file" style="display: inline-block;font-size: medium;"></label>
                <input id="image" type="file" name="image_product" style="display: none;" required><br>
                </td>
                </tr>
        </table>
        <button type='submit' class="save" style="margin-right:220px ;">حفظ</button>
    </form>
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
    if(isset($_GET['msg'])&&$_GET['msg']=="big_image"){
        echo "<script>alert('حجم الصورة كبير');</script>";
    }
    else if(isset($_GET['msg'])&&$_GET['msg']=="ok"){
        echo "<script>alert('تمت الاضافة');</script>";
    }
    ?>
</body>

</html>