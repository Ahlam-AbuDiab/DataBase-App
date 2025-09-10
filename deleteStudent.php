<?php
include "connectionOnDatabase.php";
if($_GET["id"]){
    $id = $_GET["id"];
    echo $id;
    $sql = "DELETE FROM students WHERE id=$id ";
    $result = $conn->query($sql);
    if($result == true){
       header("Location:viewStudents.php?deleted=true");
    }
}
?>