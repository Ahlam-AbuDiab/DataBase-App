<html lang ="en">
    <head>
        <meta charset = "UTF-8">
        <meta name = "viewport" content = "width = devuce-width, initial scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
 
        <title>login</title>
    </head>
    <body>
        <center>
            <h1 class="mb-4">Hello in login page</h1>
            <div class="container mt-5">
            <div class="card p-4 shadow">
            <?php
               if(isset($_GET["statusCode"])){
                if($_GET["statusCode"]=="201"){
                    echo "<b> Account created</b>";
                }
               }
            ?>
            <form action="login_manger_teacher_i.php" method="post" >
                <div class="mb-3">
                <label>email</label>
                <input type="email" name ="email">
                <br>
            </div>
                <div class="mb-3">
                <label>password</label>
                <input type="password" name="password">
                <br>
            </div>
                <input type="submit" name="login" value="login">
            </form>
            </div>
            </div>
        </center>
</body>
</html>