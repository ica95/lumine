<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h1>Sign In</h1>

@if(session('success'))
    <p style="color:green;">
        {{ session('success') }}
    </p>
@endif

@if(session('error'))
    <p style="color:red;">
        {{ session('error') }}
    </p>
@endif

<form action="/ceklogin" method="POST">
    @csrf

    <p>Email</p>
    <input type="email" name="email">

    <p>Password</p>
    <input type="password" name="password">

    <br><br>

    <button type="submit">Login</button>

</form>

<br>

<a href="/register">
    Belum punya akun? Sign Up
</a>

</body>
</html>