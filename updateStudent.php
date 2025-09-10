<html lang ="en">
    <head>
        <meta charset = "UTF-8">
        <meta name = "viewport" content = "width = devuce-width, initial scale=1.0"> 
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <title>update student</title>
    </head>
    <body>
        <center>
            <h1 class="mb-4">Hello in student update page</h1>
            
        </center> 
        <center>
            <div class="container mt-5">
            <div class="card p-4 shadow">
            <form action="updateStudent_logic.php" method="post">
                <input type="hidden" name ="std_id" value="<?php echo $_GET["id"];?>">
                <div class="mb-3">
                <input type="text" name="new_std_name" placeholder="std name" value ="<?php echo $_GET["name"]?>">
                <br>
</div>
                <div class="mb-3">
                <input type="text" name="new_gpa" placeholder="gpa" value ="<?php echo $_GET["gpa"]?>">
                <br>
</div>
                <div class="mb-3">
                <input type="email" name="new_email" placeholder="email" value="<?php echo $_GET["email"]?>">
                <br>
</div>
                <input type="submit" value="update student" name="update_student">
                <br>
            </form>
</div>
</div>
        </center>
</body>
</html>