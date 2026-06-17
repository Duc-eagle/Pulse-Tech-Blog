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
<h3>Update</h3>

<form method="post" action="{{ route('comments.update', $comment->id) }}">
    @csrf
    @method('PUT')
    Content: <input type="text" name="content" value="{{ $comment->content }}">
    <br>
    Status:
    <br>
    Visible <input type="radio" name="status" value="visible" @checked($comment->status == 'visible')>

    Hidden <input type="radio" name="status" value="hidden" @checked($comment->status == 'hidden')>
    <br>

    User
    <select name="user_id">
        @foreach($users as $user)
            <option value="{{ $user->id }}"
            @if($user->id == $comment->user_id)
                {{ 'selected' }}
            @endif
            >
                {{ $user->username }}
            </option>
        @endforeach
    </select>
    <br>
    Post
    <select name="post_id">
        @foreach($posts as $post)
            <option value="{{ $post->id }}"
            @if($post->id == $comment->post_id)
                {{ 'selected' }}
            @endif
            >
                {{ $post->title }}
            </option>
        @endforeach
    </select>

    <br>

    <button>Update</button>
</form>
</body>
</html>

