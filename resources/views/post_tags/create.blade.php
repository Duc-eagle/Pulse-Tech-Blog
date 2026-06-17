<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Thêm Thẻ bài viết</title>
</head>
<body>
<div class="container">
    <h1>Thêm Thẻ bài viết</h1>

    <form action="{{ route('post_tags.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="post_id">Bài viết:</label>
            <select class="form-control" id="post_id" name="post_id" required>
                <option value="">Chọn bài viết</option>
                @foreach($posts as $post)
                    <option value="{{ $post->id }}">{{ $post->title }}</option>
                @endforeach
            </select>
            @error('post_id')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label for="tag_id">Thẻ:</label>
            <select class="form-control" id="tag_id" name="tag_id" required>
                <option value="">Chọn thẻ</option>
                @foreach($tags as $tag)
                    <option value="{{ $tag->id }}">{{ $tag->tag_name }}</option>
                @endforeach
            </select>
            @error('tag_id')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-success">Lưu</button>
        <a href="{{ route('post_tags.index') }}" class="btn btn-secondary">Quay lại</a>
    </form>
</div>
</body>
</html>
