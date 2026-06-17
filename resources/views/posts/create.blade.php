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
    <h3>Add a post</h3>

    <form action="{{ route('posts.store')  }}" method="post">
        @csrf
        Title: <input type="text" name="title">
        <br>
        Slug: <input type="text" name="slug">
        <br>
        Content: <input type="text" name="content">
        <br>
        Status:
        <br>
        Published <input type="radio" name="status" value="published">
        Draft <input type="radio" name="status" value="draft">
        Archived <input type="radio" name="status" value="archived">
        <br>
        View:
        <input type="number" name="view_count">
        <br>

        Username:
        <select name="user_id">
            @foreach($users as $user)
                <option value="{{ $user->id }}">
                    {{ $user->username }}
                </option>
            @endforeach
        </select>
        <br>
        Category:
        <select name="category_id">
            @foreach($categories as $category)
                <option value="{{ $category->id }}">
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        <br>
        <button>Add</button>
    </form>
</body>
</html>
