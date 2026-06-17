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
<h3>Update a post</h3>

<form action="{{ route('posts.update' , $post->id) }}" method="post">
    @csrf
    @method('PUT')
    Title: <input type="text" name="title" value="{{ $post->title }}">
    <br>
    Slug: <input type="text" name="slug" value="{{ $post->slug }}">
    <br>
    Content: <input type="text" name="content" value="{{ $post->content }}">
    <br>
    Status:
    <br>
    Published <input type="radio" name="status" value="published" @checked($post->status == 'published')>
    Draft <input type="radio" name="status" value="draft" @checked($post->status == 'draft')>
    Archived <input type="radio" name="status" value="archived" @checked($post->status == 'archived')>
    <br>
    View:
    <input type="number" name="view_count" value="{{ $post->view_count }}">
    <br>

    Username:
    <select name="user_id">
        @foreach($users as $user)
            <option value="{{ $user->id }}"
            @if($user->id == $post->user_id)
                {{ 'selected' }}
            @endif
            >
                {{ $user->username }}
            </option>
        @endforeach
    </select>
    <br>
    Category:
    <select name="category_id">
        @foreach($categories as $category)
            <option value="{{ $category->id }}"
            @if($category->id == $post->category_id)
                {{ 'selected' }}
            @endif
            >
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    <br>
    <button>Update</button>
</form>
</body>
</html>
