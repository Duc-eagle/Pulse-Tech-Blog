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
    <h3>Comment List</h3>
    <a href="{{ route('comments.create') }}">Add</a>
    <table border="1px" cellpadding="0" cellspacing="0" width="100%">
        <tr>
            <th>ID</th>
            <th>Content</th>
            <th>Status</th>
            <th>User</th>
            <th>Post</th>
            <th></th>
            <th></th>
        </tr>

        @foreach($comments as $comment)
            <tr>
                <td>{{ $comment->id }}</td>
                <td>{{ $comment->content }}</td>
                <td>{{ $comment->status }}</td>
                <td>{{ $comment->user->username }}</td>
                <td>{{ $comment->post->title }}</td>
                <td>
                    <a href="{{ route('comments.edit', $comment->id) }}">Edit</a>
                </td>
                <td>
                    <form method="post" action="{{ route('comments.destroy', $comment->id) }}">
                        @csrf
                        @method('DELETE')
                        <button>Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
</body>
</html>
