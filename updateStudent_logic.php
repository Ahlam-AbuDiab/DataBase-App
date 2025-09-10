<?php

include "connectionOnDatabase.php";

if($conn->error == false){
    if(isset($_POST["update_student"])){
      $id = $_POST["std_id"];
      $std_name = $_POST["new_std_name"];
      $std_gpa = (float) $_POST["new_gpa"];
      $email = $_POST["new_email"];

      $sql = "UPDATE students SET name='$std_name', gpa= $std_gpa, email= '$email'
              WHERE id= $id";
     $result = $conn->query($sql);
     if($result == true){
        header("Location:viewStudents.php?updated=true");
     }else{
        echo "Fail";
     }
    }
}
    
?> 