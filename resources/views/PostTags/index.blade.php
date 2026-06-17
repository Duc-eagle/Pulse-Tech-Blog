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
    <h3>PostTag List</h3>
    <a href="{{ route('postTags.create') }}">Add a post tag</a>
    <table border="1px" cellspacing="0" cellpadding="0" width="100%">
        <tr>
            <th>ID</th>
            <th>Post</th>
            <th>Tag</th>
            <th>Display Order</th>
            <th></th>
            <th></th>
        </tr>

        @foreach($postTags as $postTag)
            <tr>
                <td>{{ $postTag->id }}</td>
                <td>{{ $postTag->post->title }}</td>
                <td>{{ $postTag->tag->name }}</td>
                <td>{{ $postTag->display_order }}</td>
                <td>
                    <a href="{{ route('postTags.edit', $postTag->id) }}">Edit</a>
                </td>
                <td>
                    <form action="{{ route('postTags.destroy', $postTag->id) }}" method="post">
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
