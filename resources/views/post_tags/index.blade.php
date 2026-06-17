<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Danh sách thẻ bài viết</title>
</head>
<body>
<div class="container">
    <h1>Danh sách Thẻ bài viết</h1>
    <a href="{{ route('post_tags.create') }}" class="btn btn-primary">Thêm Thẻ bài viết</a>

    <table class="table table-striped mt-3" border="1px" cellspacing="0" cellpadding="0" width="100%">
        <thead>
        <tr>
            <th>ID</th>
            <th>Bài viết</th>
            <th>Thẻ</th>
            <th>Thời gian tạo</th>
            <th>Hành động</th>
        </tr>
        </thead>
        <tbody>
        @foreach($postTags as $postTag)
            <tr>
                <td>{{ $postTag->id }}</td>
                <td>{{ $postTag->post->title ?? 'N/A' }}</td>
                <td>{{ $postTag->tag->tag_name ?? 'N/A' }}</td>
                <td>{{ $postTag->created_at }}</td>
                <td>
                    <a href="{{ route('post_tags.edit', $postTag) }}" class="btn btn-warning btn-sm">Sửa</a>
                    <form action="{{ route('post_tags.destroy', $postTag) }}" method="POST" style="display:inline;">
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
