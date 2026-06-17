<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h3>SIGN UP</h3>

    <form method="post" action="{{ route('users.store') }}">
        @csrf
        Full Name: <input type="text" name="full_name"> <br>
        Username: <input type="text" name="username"> <br>
        Email: <input type="email" name="email"> <br>
        Phone: <input type="text" name="phone"> <br>
        Address: <input type="text" name="address"> <br>
        Password: <input type="password" name="password"> <br>

        <button>
            Sign Up
        </button>
    </form>
</body>
</html>
