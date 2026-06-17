<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

    <style>
        table,  td , th{
            border: 1px solid black;
            border-collapse: collapse;
        }
        table {
            width: 100%;
        }
    </style>
</head>
<body>
    <h3>User list</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Username</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Address</th>
            <th>Role</th>
            <th>Created At</th>
            <th>Updated At</th>
            <th></th>
            <th></th>
        </tr>

        @foreach($users as $user)
            <tr>
                <td> {{ $user->id }}</td>
                <td> {{ $user->full_name }}</td>
                <td> {{ $user->username }}</td>
                <td> {{ $user->email }}</td>
                <td> {{ $user->phone }}</td>
                <td> {{ $user->address }}</td>
                <td> {{ $user->role }}</td>
                <td> {{ $user->created_at }}</td>
                <td> {{ $user->updated_at }}</td>

                <td>
                    <form method="post" action="{{ route('users.destroy', $user->id) }}">
                        @csrf
                        @method('DELETE')
                        <button>Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
</body>
</html>
