<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
        }
        table {
            width: 100%;
        }
    </style>
</head>
<body>
    <h3>Tags List</h3>
    <a href="{{ route("tags.create") }}">Add a tag</a>

    <table class="table">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Slug</th>
            <th>Created At</th>
            <th>Updated At</th>
            <th></th>
            <th></th>
        </tr>

        @foreach($tags as $tag)
            <tr>
                <td> {{ $tag->id }}</td>
                <td> {{ $tag->name }}</td>
                <td> {{ $tag->slug }}</td>
                <td> {{ $tag->created_at }}</td>
                <td> {{ $tag->updated_at }}</td>
                <td>
                    <a href="{{ route("tags.edit" , $tag->id)  }}">Edit</a>
                </td>

                <td>
                    <form method="post" action="{{ route('tags.destroy' , $tag->id) }}">
                        @csrf
                        @method('DELETE')
                        <button>DELETE</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
</body>
</html>
