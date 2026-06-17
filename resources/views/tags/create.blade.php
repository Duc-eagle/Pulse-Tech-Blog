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
    <h3>Add a Tag</h3>
    <form method="post" action="{{ route('tags.store') }}">
        @csrf
        Name: <input type="text" name="name"><br>
        Slug: <input type="text" name="slug"><br>
        Created At: <input type="datetime-local" name="created_at" step="1"> <br>
        Updated At: <input type="datetime-local" name="updated_at" step="1"> <br>

        <button>Add</button>
    </form>
</body>
</html>
