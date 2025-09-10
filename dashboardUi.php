<?php
session_start();
if(isset($_SESSION["authUser"])!= true){
    header("Location:login_manger_teacher_ui.php");
}
$name = $_SESSION["authUser"]["name"];
$type = $_SESSION["authUser"]["type"];
?>
<html lang ="en">
    <head>
        <meta charset = "UTF-8">
        <meta name = "viewport" content = "width = devuce-width, initial scale=1.0"> 
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

        <title>Dashboard</title>
    </head>
    <body class="bg-light">
        <center>
            <h1 class="mb-4">👋Hello <?php echo $type;echo " "; echo $name?> to Dashboard</h1>

        </center> 
        
        <?php
        if($type == "teacher"){?>
        <div class="container text-center mt-5">
    <div class="card shadow p-5">
      <p class="lead">Welcome to your dashboard. Use the options below:</p>
      <div class="d-flex justify-content-center gap-3 mt-4">
        <a href="addStudent_ui.php" class="btn btn-primary btn-lg">➕ Add Student</a>
        <a href="viewStudents.php" class="btn btn-success btn-lg">📋 View Students</a>
      </div>
    </div>
  </div>


        <?php
        }else{?>
             <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container text-center mt-5">
    <div class="card shadow p-5">
      <p class="lead">Welcome to your dashboard. Use the options below:</p>
      <div class="d-flex justify-content-center gap-3 mt-4">
        <a href="addStudent_ui.php" class="btn btn-primary btn-lg">➕ Add Student</a>
        <a href="#" class="btn btn-success btn-lg">➕ Add manager</a>
      </div>
    </div>
  </div>

      <?php
        }



        ?>
</body>
</html>
