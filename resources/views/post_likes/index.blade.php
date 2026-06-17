<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Danh sách lượt thích</title>
</head>
<body>
<div class="container">
    <h1>Danh sách Lượt thích</h1>
    <a href="{{ route('post_likes.create') }}" class="btn btn-primary">Thêm Lượt thích</a>

    <table class="table table-striped mt-3" border="1px" cellspacing="0" cellpadding="0" width="100%">
        <thead>
        <tr>
            <th>ID</th>
            <th>Người dùng</th>
            <th>Bài viết</th>
            <th>Thời gian</th>
            <th>Hành động</th>
        </tr>
        </thead>
        <tbody>
        @foreach($postLikes as $like)
            <tr>
                <td>{{ $like->id }}</td>
                <td>{{ $like->user->full_name ?? 'N/A' }}</td>
                <td>{{ $like->post->title ?? 'N/A' }}</td>
                <td>{{ $like->created_at }}</td>
                <td>
                    <a href="{{ route('post_likes.edit', $like) }}" class="btn btn-warning btn-sm">Sửa</a>
                    <form action="{{ route('post_likes.destroy', $like) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Bạn chắc chứ?')">Xóa</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
</body>
</html>
