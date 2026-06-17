<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Admin Login</title>

    <style>
        body {
            background-color: #000000;
        }
    </style>
</head>
<body>


    <div class="login-form">
        <h2>ADMIN LOGIN</h2>

        <form method="post" action="">
            @csrf
            Email: <input type="email" name="email"> <br>
            Password: <input type="password" name="password"> <br>
            <button>Login</button>
        </form>
    </div>

</body>
</html>
