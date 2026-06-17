<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sửa Lượt thích</title>
</head>
<body>
<div class="container">
    <h1>Sửa Lượt thích</h1>

    <form action="{{ route('post_likes.update', $postLike) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="user_id">Người dùng:</label>
            <select class="form-control" id="user_id" name="user_id" required>
                <option value="">Chọn người dùng</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ $postLike->user_id === $user->id ? 'selected' : '' }}>{{ $user->full_name }}</option>
                @endforeach
            </select>
            @error('user_id')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label for="post_id">Bài viết:</label>
            <select class="form-control" id="post_id" name="post_id" required>
                <option value="">Chọn bài viết</option>
                @foreach($posts as $post)
                    <option value="{{ $post->id }}" {{ $postLike->post_id === $post->id ? 'selected' : '' }}>{{ $post->title }}</option>
                @endforeach
            </select>
            @error('post_id')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-success">Cập nhật</button>
        <a href="{{ route('post_likes.index') }}" class="btn btn-secondary">Quay lại</a>
    </form>
</div>
</body>
</html>
