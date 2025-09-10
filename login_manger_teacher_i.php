<?php
session_start();
include "connectionOnDatabase.php";


if($conn->error  == false){
    if(isset($_POST["login"])){
        $email = $_POST["email"];
        $password = $_POST["password"];

        $sql = "SELECT * FROM admins WHERE email = '$email'";
        $result = $conn->query($sql);
        if($result->num_rows >0){
            $data = $result->fetch_assoc();
            if(password_verify($password,$data["password"])){
                $_SESSION["authUser"] = $data;
                header("Location:dashboardUi.php");
                //echo "login done"; 
            }else{
                echo "login faile";
            }
        }else{
            echo "login fail";
        }   
        
    }
}

?>
