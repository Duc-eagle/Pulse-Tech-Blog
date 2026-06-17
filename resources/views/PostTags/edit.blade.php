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

<form method="post" action="{{ route('postTags.update' , $postTag->id) }}">
    @csrf
    @method('PUT')
    Post:
    <select name="post_id">
        @foreach($posts as $post)
            <option value="{{ $post->id }}"
            @if($post->id == $postTag->post_id)
                {{ 'selected' }}
            @endif
            >
                {{ $post->title }}
            </option>
        @endforeach
    </select>
    <br>

    Tag:
    <select name="tag_id">
        @foreach($tags as $tag)
            <option value="{{ $tag->id }}"
            @if($tag->id == $postTag->tag_id)
                {{ 'selected' }}
            @endif
            >
                {{ $tag->name }}
            </option>
        @endforeach
    </select>
    <br>

    Display Order: <input type="number" name="display_order" value="{{ $postTag->display_order }}">
    <br>

    <button>Update</button>
</form>
</body>
</html>
