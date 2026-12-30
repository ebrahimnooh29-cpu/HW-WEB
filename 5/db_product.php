
<?php
//
$host = "localhost";
$dbname = "products";
$username = "root";
$password = "";
//
$pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
//
if($_SERVER["REQUEST_METHOD"]==="POST" &&isset($_POST["name_product"]) ){
    $name=$_POST["name_product"];
    $price=(double)$_POST["price_product"];
    $coupon=(double)$_POST["coupon_product"];
    if($_FILES["image_product"]["size"]>(2*1024*1024)){
        header("Location: add_product.php?msg=big_image");
        exit;
    }
    $image=file_get_contents($_FILES["image_product"]["tmp_name"]);
}
//

$selectInDB="select * from products";
$insertToDB = "insert into products (name_product, price_product,discount_coupon,image_product) VALUES (?,?,?,?)";
$update_for_ID="update products set  name_product=?,price_product=?,discount_product=?,image_product=? where productID=?";
$delete_for_ID="delete from products  where productID=?";
//
if(isset($_POST["type"])&&$_POST["type"]==="insert_product"){
    $stmt=$pdo->prepare($insertToDB);
    $stmt->execute([$name,$price,$coupon,$image]);
    header("Location: add_product.php?msg=ok");
exit;
}
//
if(isset($_POST["type"])&&$_POST["type"]==="update_product"){
    if($_POST["productID"]=="0"){
        header("Location: face_apdate_product.php?msg=not_found");
        exit;
    }
    $ID=$_POST["product_ID"];
    $stmt=$pdo->prepare($update_for_ID); 
    $stmt->execute([$name,$price,$coupon,$image,$ID]);
    header("Location: main.php?msg=ok");
exit;
}
//
if(isset($_POST["type_btn"])&&$_POST["type_btn"]==="update"){
    $productID=$_POST["productID"];
    header("Location: face_apdate_product.php?productID=$productID");
    exit;
}
//
if(isset($_POST["type_btn"])&&$_POST["type_btn"]==="delete"){
    $productID=$_POST["productID"];
    $stmt=$pdo->prepare($delete_for_ID); 
    $stmt->execute([$productID]);
    header("Location: face_product.php?msg=ok_delete");
    exit;
}

//

$result = $pdo->query($selectInDB);

function face_product(){
    global $result;
    echo "<div class='cards'>";
     if($result&&$result->rowCount()!==0){
        $finfo=new finfo(FILEINFO_MIME_TYPE);
         while($row = $result->fetch(PDO::FETCH_ASSOC)){
            $mime=$finfo->buffer($row["image_product"])?:"image/png";
            
            echo "
            
    <div class='card'>";

            echo '<img  src="data:'.$mime.';base64,'.base64_encode($row["image_product"]??"").'"alt="studentt">';
            echo "
                <div class='card_body'>
                    <p> الاسم : ",$row["name_product"],"</p>
                    <p> السعر : ",$row["price_product"],"</p>
                    <p> الخصم : ",$row["discount_coupon"],"</p>
                    <p> المتبقي : ",($row["price_product"]-$row["discount_coupon"]),"</p>
                </div>";
                echo "
                <form action='db_product.php' method='post'>
                <input name='productID' type='hidden' value='",$row["productID"],"'>
                
                <button type='submit' class='update' name='type_btn' value='update'>تعديل</button>
                <button type='submit' class='delete' name='type_btn' value='delete'>حذف</button>
                </form>
                </div> ";
         }
     }
     else 
        echo "<h3>"."لا يوجد منتجات "."<h3>";
    echo "</div>";
}
//
function show_product(){
    global $result;
     if($result&&$result->rowCount()!==0){
        $finfo=new finfo(FILEINFO_MIME_TYPE);
         while($row = $result->fetch(PDO::FETCH_ASSOC)){
            $mime=$finfo->buffer($row["image_product"])?:"image/png";
 //
            echo "
                <tr>
                    <td> ".$row["name_product"]."</td>
                    <td> ".$row["price_product"]."</td>
                    <td> ".$row["discount_coupon"]."</td>
                    <td> ".($row["price_product"]-$row["discount_coupon"])."</td>";
                echo'
                    <td> <img style="width:80px" src="data:'.$mime.';base64,'.base64_encode($row["image_product"]??"").'"alt="studentt"></td>
                    </tr>
                ';
         }
     }
     else 
        echo "<h3> لا يوجد منتجات <h3>";
}
//
function update_product(){
    echo '
    <form action="db_product.php" method="post" enctype="multipart/form-data">
        <input type="hidden" value="update_product" name="type">
        <input type="hidden" value="';
        if(isset($_GET["productID"])){
            echo $_GET["productID"];}
        else{
            echo "0";
        }
            echo 
        '" name="productID">
        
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
                    <input type="text" name="price_product" required><br>
                </td>
            <tr>
                <td>
                    <label for="">كوبون الخصم</label>
                </td>
                <td>

                    <input type="text" name="discount_coupon" required><br>
                </td>
                <tr>
                    <td>
                <label for="">صورة المنتج</label>
                    </td>
                    <td>
                        <label for="image" class="image_file" style="display: inline-block;font-size: medium;"> </label>
                <input id="image" type="file" name="image_product" style="display: none;" required><br>
                </td>
                </tr>
        </table>
        <button class="save" style="margin-right:220px ;">حفظ</button>
    </form>
    ';
}
?>