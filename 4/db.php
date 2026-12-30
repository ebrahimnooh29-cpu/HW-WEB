
<?php
//
$host = "localhost";
$dbname = "stydent_school";
$username = "root";
$password = "";

//
$conn = new mysqli($host, $username, $password, $dbname);
if($conn->connect_error) die("فشل".$conn->connect_error);
$conn->set_charset("utf8mb4");
//
if($_SERVER["REQUEST_METHOD"]==="POST" && isset($_POST["name"])){
$name=$_POST["name"];
$age=(int)$_POST["age"];
$gander=$_POST["gander"];
if($_FILES["image"]["size"]>(2*1024*1024)){         
 die("<script>
 alert('حجم الصورة كبير ');
 </script>
 ");
}
$image=file_get_contents( $_FILES["image"]["tmp_name"]);
$insertToDB = "insert into students (name, age,gander,image) VALUES (?,?,?,?)";
$stmt=$conn->prepare($insertToDB);
$stmt->bind_param("sisb",$name,$age,$gander,$image);
$stmt->send_long_data(3,$image);
$stmt->execute();
$stmt->close();
header("Location: main.php");
exit;
}
$selectInDB="select * from students";
$result = $conn->query($selectInDB);

function show_stds(){
    global $result;
echo "<div class='cards'>";
     if($result&&$result->num_rows!==0){
         while($row = $result->fetch_assoc()){
            $mime=(new finfo(FILEINFO_MIME_TYPE))->buffer($row["image"])?:"image/png";
            echo "
    <div class='card'>";

            echo '<img src="data:'.$mime.';base64,'.base64_encode($row["image"]??"").'"alt="studentt">'."
                <div class='card_body'>
                <h4> الرقم : ".$row["studentID"]."</h4>
                    <h4> الاسم : ".$row["name"]."</h4>
                    <p> العمر : ".$row["age"]."</p>
                    <p> الجنس : ".$row["gander"]."</p>
                </div>
                </div>";
         }
     }
     else 
        echo "<h3>"."لا يوجد طلاب "."<h3>";
    echo "</div>";
}
?>