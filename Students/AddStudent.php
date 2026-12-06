<?php
require_once '../Db/Db.php';

$StudentName = $_POST['StudentName'];


$StudentPhone = $_POST['StudentPhone'];


$StudentAddress = $_POST['StudentAddress'];


$RegDate = $_POST['RegDate'];


#SELECT `StudentID`, `StudentName`, `StudentPhone`, `StudentAddress`, `RegDate` FROM `student_rigister` WHERE 1

$sql="INSERT INTO student_rigister(StudentName,StudentPhone,StudentAddress,RegDate) 



        VALUES('$StudentName','$StudentPhone','$StudentAddress','$RegDate')";


      $conn->exec($sql);

      echo "register successful";
      include 'StudentsList.php';

      exit();

?>