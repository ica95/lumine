<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

<h1>Sign Up</h1>

<form action="/pasien/store" method="POST">
    @csrf

    <p>Nama Pasien</p>
    <input type="text" name="nama_pasien">

    <p>Email</p>
    <input type="email" name="email">

    <p>Password</p>
    <input type="password" name="password">

    <br><br>

    <button type="submit">Register</button>

</form>

<br>

<a href="/login">
    Sudah punya akun? Sign In
</a>

</body>
</html>