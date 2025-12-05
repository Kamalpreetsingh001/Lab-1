<!DOCTYPE html>
<html>
<head>
    <title>Page1</title>
</head>
<body>

@auth
    <h1>Hello {{$user}}</h1>

    <form action="/logout" method="POST">
        @csrf
        <button>Logout</button>
    </form>

@else

    <h1>you are not authenticated. You must log in first.</h1>
    <a href="/">Go to Login</a>

@endauth

</body>
</html>
