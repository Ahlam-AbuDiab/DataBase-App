<?php
include "connectionOnDatabase.php";
function validataData($data){
    $data = trim($data);
    $data = htmlspecialchars($data);
    return $data;
}
if($conn->connect_error == false){
   // print_r($_POST);
 if(isset($_POST["create_account"])){
    //$name = $_POST[ "name"];
    $name = validataData($_POST[ "name"]);
    //$email = $_POST["email"];
    $email = validataData($_POST["email"]);
   // $password = $_POST["password"]; lect1 
    //$password = password_hash($_POST["password"],PASSWORD_BCRYPT);
    $password = password_hash(validataData($_POST["password"]),PASSWORD_BCRYPT);
    $type = $_POST["type"];

    $sql = "INSERT INTO admins (`name`,`email`,`password`,`type`)
          VALUES ('$name', '$email', '$password', '$type')";
    $result = $conn->query($sql);
    if($result==true){
        header("Location:login_manger_teacher_ui.php?statusCode=201");
       // echo "insertion done";
    }else{
        echo "fail";
    }
}
}
 
   

?>