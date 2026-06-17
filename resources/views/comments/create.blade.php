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
    <h3>Add</h3>

    <form method="post" action="{{ route('comments.store') }}">
        @csrf
        Content: <input type="text" name="content">
        <br>
        Status:
        <br>
        Visible <input type="radio" name="status" value="visible">

        Hidden <input type="radio" name="status" value="hidden">
        <br>

        User
        <select name="user_id">
            @foreach($users as $user)
                <option value="{{ $user->id }}">
                    {{ $user->username }}
                </option>
            @endforeach
        </select>
        <br>
        Post
        <select name="post_id">
            @foreach($posts as $post)
                <option value="{{ $post->id }}">
                    {{ $post->title }}
                </option>
            @endforeach
        </select>

        <br>

        <button>Add</button>
    </form>
</body>
</html>
