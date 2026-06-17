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
    <h3>Category List</h3>
    <a  href="{{ route('categories.create') }}">Add a Category</a>
    <table border="1px" cellpadding="0" cellspacing="0" width="100%">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Slug</th>
            <th>Description</th>
            <th>Created At</th>
            <th>Updated At</th>
            <th></th>
            <th></th>
        </tr>

        @foreach ($categories as $category)
            <tr>
                <td>
                    {{ $category->id }}
                </td>
                <td>
                    {{ $category->name }}
                </td>
                <td>
                    {{ $category->slug }}
                </td>
                <td>
                    {{ $category->description }}
                </td>
                <td>
                    {{ $category->created_at }}
                </td>
                <td>
                    {{ $category->updated_at }}
                </td>
                <td>
                    <a href="{{ route('categories.edit', $category->id) }}">Edit</a>
                </td>
                <td>
                    <form method="post" action="{{ route('categories.destroy' , $category->id) }}">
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
