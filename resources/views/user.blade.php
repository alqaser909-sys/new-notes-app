<!DOCTYPE html>
<html >
<head>
   
    <title>UserDetails</title>
</head>
<body>
    <h1>User Details</h1>
    <p>Name : {{ $user['name'] }}</p>
    <p>Email : {{ $user['email'] }}</p>
    <p>Phone Number: {{ $user['phone_number'] }}</p>
    <p><a href="{{ url('/users') }}">Back to users </a></p>
    <p><a href="/">Home</a></p>
    
    
</body>
</html>