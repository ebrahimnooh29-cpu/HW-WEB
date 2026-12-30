
<?php
//
$host = "localhost";
$dbname = "products";
$username = "root";
$password = "";
//
$pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
//
$name=$_POST["name_user"];
$password=$_POST["password_user"];
$type=$_POST["type_user"];
$selectInDB="select * from users";
$insertToDB = "insert into users (name_user,type_user,password) VALUES (?,?,?)";
//
if(isset($_POST["type"])&&$_POST["type"]==="mangement_user"){
    $stmt=$pdo->prepare($insertToDB);
    $stmt->execute([$name,$password,$type]);
    header("Location: mangement_user.php?msg=ok");
    exit;
}
//
if(isset($_POST["type"])&&$_POST["type"]=="login"){
    $result = $pdo->query($selectInDB);
    while($row = $result->fetch(PDO::FETCH_ASSOC)){
    if($type=="admin"){
        if($row["type_user"]==$type){
            if($row["name_user"]==$name){
                if($row["password"]==$password){
                    header("Location: show_product.php?msg=ok");
                    exit;
                }
            }
        }
    }
    else if($type=="enduser"){
        if($row["type_user"]==$type){
            if($row["name_user"]==$name){
                if($row["password"]==$password){
                    header("Location: main.php?msg=ok");
                    exit;
                }
            }
        }
    }      
    }
}

    header("Location: login.php?msg=not_found");
    exit;
?>