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
    <h3>List</h3>
    <a href="{{ route('likes.create') }}">Add</a>
    <table border="1px" cellspacing="0" cellpadding="0" width="100%">
        <tr>
            <th>ID</th>
            <th>User</th>
            <th>Post</th>


        </tr>

        @foreach($likes as $like)
            <tr>
                <td>{{ $like->id }}</td>
                <td>{{ $like->user->username }}</td>
                <td>{{ $like->post->title }}</td>
            </tr>
        @endforeach
    </table>
</body>
</html>
