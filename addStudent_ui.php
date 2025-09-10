<html lang ="en">
    <head>
        <meta charset = "UTF-8">
        <meta name = "viewport" content = "width = devuce-width, initial scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <title>add student</title>
    </head>
    <body>
        <div class="container mt-5">
        <div class="card p-4 shadow">
        <center>
            <h1 class="mb-4">Hello in student add page</h1>

        </center>
        <center>
            <form action="addStudent_logic.php" method="post">
                <div class="mb-3">
                <input type="text" name="std_name" placeholder="std name">
                <br>
                </div>
                <div class="mb-3">
                <input type="text" name="gpa" placeholder="gpa">
                <br>
                </div>
                <div class="mb-3">
                <input type="email" name="email" placeholder="email">
                <br>
                </div>
                <!--<input type="password" name="password" placeholder="password">
                <br>
-->
                <input type="submit" value="add student" name="add_student">
                <br>
            </form>
        </center>
</div>
</div>
</body>
</html>
