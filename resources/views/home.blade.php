<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
</head>
<body>

<h1>Login Page</h1>

@auth
    <p>Congratulation for registration </p>

    <form action="/logout" method="POST">
        @csrf
        <button>Logout</button>
    </form>

@else

    <div style="border:2px solid #444; padding:10px; border-radius:10px">
        <h2>Login</h2>
        <form action="/login" method="POST">
            @csrf
            <input type="text" name="loginName" placeholder="username"><br>
            <input type="password" name="loginPassword" placeholder="password"><br>
            <button>Login</button>
        </form>
    </div>

    <br>
    <a href="/register">Create a new account</a>

@endauth

</body>
</html>
