<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

<h1>Registration</h1>

<form action="/register" method="POST">
    @csrf
    <input type="text" name="name" placeholder="username"><br>
    <input type="email" name="email" placeholder="email"><br>
    <input type="password" name="password" placeholder="password"><br>
    <button>Submit</button>
</form>

<a href="/">Back to Login</a>

</body>
</html>
