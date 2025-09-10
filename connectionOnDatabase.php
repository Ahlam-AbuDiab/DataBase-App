<?php


$host = "localhost";
$username="root";
$password ="12345";
$database_name= "projectDB";
$conn = new mysqli($host,$username,$password,$database_name);
/*
if($conn->error == true){
    echo "connection fail";
} else{
    echo "connected";
}
    */
?>