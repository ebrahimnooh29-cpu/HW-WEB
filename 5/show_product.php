<?php
require "db_product.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>show products</title>
    <link rel="stylesheet" href="style.css">
    
</head>
<body>
    <table border=1>
        <tr>
    <th>اسم المنتج</th>
    <th>سعر المنتج </th>
    <th>كوبون الخصم </th>
    <th>المبلغ المتبقي </th>
    <th>صورة المنتج </th>
</tr>
<?php
    show_product();
?>
</table>
</body>
</html>