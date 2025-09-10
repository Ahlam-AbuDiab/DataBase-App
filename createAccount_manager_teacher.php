<html lang ="en">
    <head>
        <meta charset = "UTF-8">
        <meta name = "viewport" content = "width = devuce-width, initial scale=1.0"> 
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

        <title>create account</title>
    </head>
    <body>
        <center>
        <h1 class="mb-4">Hello in website</h1>
        <div class="container mt-5">
        <div class="card p-4 shadow">
        <form action="createAccount_manager_teacher_logic.php " method="post">
            <div class="mb-3">
            <input type="text" name ="name" placeholder ="name">
            <br>
</div>
            <div class="mb-3">
            <input type="email" name ="email" placeholder ="email">
            <br>
</div>
            <div class="mb-3">
            <input type="password" name ="password" placeholder ="password">
            <br>
</div>
            <div class="mb-3">
            manager
            <input type="radio" name ="type" value ="manager">
            teacher
            <input type="radio" name ="type" value ="teacher">
</div>
            <input type="submit" value="create" name="create_account" >
        </form>
    </center>
</div>
</div>
    </body>
       
</html>