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
    <h3>Post list</h3>
    <a href="{{ route('posts.create') }}">Add a post</a>
    <table border="1px" cellpadding="0" cellspacing="0" width="100%">
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Slug</th>
            <th>Content</th>
{{--            <th>Thumbnail</th>--}}
            <th>Status</th>
            <th>View</th>
            <th>Creator</th>
            <th>Category</th>
            <th></th>
            <th></th>

        </tr>

        @foreach($posts as $post)
            <tr>
                <td>{{ $post->id }}</td>
                <td>{{ $post->title }}</td>
                <td>{{ $post->slug }}</td>
                <td>{{ $post->content }}</td>
                <td>{{ $post->status }}</td>
                <td>{{ $post->view_count }}</td>
                <td>{{ $post->user->username }}</td>
                <td>{{ $post->category->name }}</td>

                <td>
                    <a href="{{ route('posts.edit', $post->id) }}">Edit</a>
                </td>

                <td>
                    <form method="post" action="{{ route('posts.destroy', $post->id) }}">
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
