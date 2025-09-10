<?php
session_start();
$authId = $_SESSION["authUser"]["id"];
include "connectionOnDatabase.php";

if($conn->error == false){
    if(isset($_POST["add_student"])){
      $std_name = $_POST["std_name"];
      $std_gpa = (float) $_POST["gpa"];
      $email = $_POST["email"];
      $password =rand(100,200). $std_name. rand(200,300);
      //echo $password . ", " . $email;]
      if(empty($std_name) || empty($std_gpa) || empty($email)){
        header("Location:addStudent_ui.php");
      }else{
      $sql = "INSERT INTO students (`name`, `gpa`, `email`, `password`, `admin_id`)
            VALUES ('$std_name', $std_gpa, '$email', '$password', $authId )";
     $result = $conn->query($sql);
     if($result == true){
        header("Location:viewStudents.php?created=true");
       //echo "Done";
     }else{
        echo "Fail";
     }
    }
}
}
    
?>