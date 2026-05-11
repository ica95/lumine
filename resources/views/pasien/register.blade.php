<!DOCTYPE html>
<html>
<head>
    <title>Register Pasien</title>
</head>
<body>

<h1>Register Pasien</h1>

<form action="/register/store" method="POST">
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

</body>
</html>