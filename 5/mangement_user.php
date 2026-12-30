<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>add product</title>
    <link rel="stylesheet" href="style.css">
    <style>
        input,.user {
            width: 200px;
            height: 20px;
            display: inline;
            margin: 3px;
        }
        select,option{
            font-size: 20px;
            display: inline-block;
        }
        form{
            border: 2px solid;
        }
    </style>
</head>

<body>
    <div style="width:200px;margin-right: 15%;">
            واجهة اضافة مستخدم
        </div>
    <form>
        <input type="hidden" value="mangement_user">
        <table>
            <tr>
                <td>
                    <label for="">اسم المستخدم</label>
                </td>
                <td>
                    <input type="text" name="name_product" required><br>
                </td>
            </tr>
            <tr>
                <td>
                    <label for="">كلمة السر </label>
                </td>
                <td>
                    <input type="text" name="name_product" required><br>
                </td>
            <tr>
                <td>
                    <label for="">نوع الحساب</label>
                </td>
                <td> 
                <input type="text" list="list" name="type_user">
                    <datalist  id="list">
                        <option value="admin">
                        <option value="enduser">
                   </datalist>
                </td>   
        </table>
        <button class="save" style="margin-right:220px ;">حفظ</button>
    </form>
    <?php
        if(isset($_GET["msg"])&&$_GET["msg"]=="ok"){
            echo "<script>alert('تم');</script>";
        }
        else if(isset($_GET["msg"])&&$_GET["msg"]=="not_found"){
            echo "<script>alert('خطأ');</script>";
        }
    ?>
</body>
</html>