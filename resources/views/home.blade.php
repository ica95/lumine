<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lumine Dental Care</title>

    <style>

        body{
            margin:0;
            font-family:Arial, Helvetica, sans-serif;
            background:#fff1f7;
        }

        .navbar{
            background:#ec4899;
            color:white;
            padding:20px 50px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .navbar a{
            color:white;
            text-decoration:none;
            margin-left:20px;
            font-weight:bold;
        }

        .hero{
            text-align:center;
            padding:100px 20px;
            background:white;
        }

        .hero h1{
            font-size:50px;
            color:#ec4899;
        }

        .hero p{
            font-size:20px;
            color:#555;
        }

        .btn{
            text-decoration:none;
            background:#ec4899;
            color:white;
            padding:15px 30px;
            border-radius:10px;
            display:inline-block;
            margin-top:20px;
        }

        .section{
            padding:60px 50px;
        }

        .section h2{
            text-align:center;
            color:#ec4899;
            margin-bottom:40px;
        }

        .dokter-container{
            display:flex;
            gap:20px;
            flex-wrap:wrap;
            justify-content:center;
        }

        .card{
            background:white;
            width:250px;
            padding:20px;
            border-radius:15px;
            box-shadow:0px 4px 10px rgba(0,0,0,0.1);
            text-align:center;
        }

        .card img{
            width:120px;
            height:120px;
            object-fit:cover;
            border-radius:50%;
        }

        footer{
            background:#ec4899;
            color:white;
            text-align:center;
            padding:20px;
            margin-top:50px;
        }

    </style>

</head>
<body>

<!-- NAVBAR -->

<div class="navbar">

    <h2>Lumine Dental Care</h2>

    <div>
        <a href="/">Home</a>
        <a href="/dokter">Dokter</a>
        <a href="/login">Login</a>
    </div>

</div>

<!-- HERO -->

<div class="hero">

    <h1>Senyum Sehat Dimulai Di Sini 🦷</h1>

    <p>
        Reservasi dokter gigi lebih mudah, cepat, dan nyaman.
    </p>

    <a href="/reservasi/create" class="btn">
        Reservasi Sekarang
    </a>

</div>

<!-- DOKTER -->

<div class="section">

    <h2>Dokter Kami</h2>

    <div class="dokter-container">

        @foreach($dokter as $d)

        <div class="card">

            <img src="{{ asset('uploads/'.$d->foto) }}">

            <h3>{{ $d->nama_dokter }}</h3>

            <p>{{ $d->jadwal_praktek }}</p>

        </div>

        @endforeach

    </div>

</div>

<!-- FOOTER -->

<footer>

    © 2026 Lumine Dental Care

</footer>

</body>
</html>