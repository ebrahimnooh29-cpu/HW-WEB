<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> صفحة اضافة الطلاب</title>
    <link rel="stylesheet" href="style home4.css">
</head>
<body>
    <center>
        <h1>اضافة طالب </h1>
        <p>املأ البيانات لاضافة الطالب </p>
    </center>
    <form action="db.php" method="post" enctype="multipart/form-data">
        
            <div>
                <label for="name">الاسم الكامل </label><br>
                <input required id="name" type="text" placeholder="ادخل اسم الطالب هنا" name="name"><br>
            
                <label for="age">العمر </label><br>
                <input required id="age" type="number" placeholder="ادخل عمر الطالب هنا" name="age">
            <div>
             
      <br>
        <div>
            
            <section>
            <label for="">الجنس :</label>
                <label for="male" >ذكر</label>
                <input id="male" class="none" type="radio" value="ذكر" name="gander" required>
                <label for="fmale">أنثى</label>
                <input id="fmale" type="radio" value="أنثى" name="gander" required>
                <br><br>
            </section>
                
            </datalist>
        </div>
        <div>
            <label for="image">ادخل صورة الطالب</label>
            <input required id="image" type="file" placeholder="ادخل صورو الطالب" name="image">
        </div>
        <span></span>
        <div><p>
             <input class="inputcreate" type="submit" value="اضافة الطالب ">
            </div>
            <center><p style="color:rgb(116, 113, 113) ;"> <a href="show.php">تصفح الطلاب الموجودين </a></p>
             </center>
    </form>
</body>
</html>