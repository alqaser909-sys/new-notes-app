<!DOCTYPE html>
<html>

<head>
    <title>Users_List</title>
</head>

<body>
    <h1>Users List</h1>
    @foreach ($users as $user )
    <p>{{ $user['name'] }}
        <a href="{{ url('/user/'.$user['id']) }}">View Details</a>
    </p>

    @endforeach

    <a href="/">Home</a>
</body>

</html>