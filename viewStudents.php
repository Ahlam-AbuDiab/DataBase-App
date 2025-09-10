<?php
session_start();
$id = $_SESSION["authUser"]["id"]; 
include "connectionOnDatabase.php";
$sql = "SELECT * FROM students WHERE admin_id =$id";
$result = $conn->query($sql);
//echo $result->num_rows;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <title>view students </title>
</head>
<body>
    <?php
    if(isset($_GET["deleted"])){
         if($_GET["deleted"] == "true"){
            echo "<h2>deleted</h2>";
         }
    }
    if(isset($_GET["created"])){
         if($_GET["created"] == true){
            echo "<h2>created</h2>";
         }
    }
    if(isset($_GET["updated"])){
         if($_GET["updated"] == true){
            echo "<h2>updated</h2>";
         }
    }
    ?>
    <div class="container mt-5">
        <div class="card p-4 shadow">
    <table border="1px" width="100%" class="table table-striped table-bordered table-hover">
        <thead class="table-dark">
        <tr>
            <th>name</th>
            <th>gpa</th>
            <th>email</th>
            <th>operations</th>
        </tr>
        </thead>
        <?php
        if($result->num_rows != 0){
            while($row = $result->fetch_assoc()){?>
                <tr>
                    <td>
                        <?php echo $row["name"]; ?>
                    </td>
                    <td>
                        <?php echo $row["gpa"]; ?>
                    </td>
                    <td>
                        <?php echo $row["email"]; ?>
                    </td>
                    <td>
                        <a href="deleteStudent.php?id=<?php echo $row["id"]?>">delete student</a>
                        <a href="updateStudent.php?id=<?php echo $row["id"]?> &name=<?php echo $row["name"]?> &gpa=<?php echo $row["gpa"]?> &email=<?php echo $row["email"]?>">update student</a>
                    </td>
                </tr>
                <?php
            }
        } 
        ?>
    </table>
    </div>
    </div>
</body>
</html>