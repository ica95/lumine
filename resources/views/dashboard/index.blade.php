<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>

    <style>

        body{
            margin:0;
            font-family:Arial, Helvetica, sans-serif;
            background:#fff1f7;
        }

        .navbar{
            background:#ec4899;
            color:white;
            padding:20px;
            font-size:28px;
            font-weight:bold;
        }

        .container{
            padding:30px;
        }

        .card-container{
            display:flex;
            gap:20px;
            flex-wrap:wrap;
        }

        .card{
            background:white;
            width:220px;
            padding:25px;
            border-radius:15px;
            box-shadow:0px 4px 10px rgba(0,0,0,0.1);
        }

        .card h2{
            margin:0;
            color:#555;
            font-size:20px;
        }

        .card p{
            font-size:40px;
            color:#ec4899;
            font-weight:bold;
            margin-top:15px;
        }

        .menu{
            margin-top:40px;
        }

        .menu a{
            text-decoration:none;
            background:#ec4899;
            color:white;
            padding:12px 20px;
            border-radius:10px;
            margin-right:10px;
            display:inline-block;
            margin-bottom:10px;
        }

        .menu a:hover{
            background:#db2777;
        }

    </style>

</head>
<body>

<div class="navbar">
    Dashboard Admin Klinik Gigi
</div>

<div class="container">

    <div class="card-container">

        <div class="card">
            <h2>Jumlah Pasien</h2>
            <p>{{ $jumlah_pasien }}</p>
        </div>

        <div class="card">
            <h2>Jumlah Dokter</h2>
            <p>{{ $jumlah_dokter }}</p>
        </div>

        <div class="card">
            <h2>Jumlah Reservasi</h2>
            <p>{{ $jumlah_reservasi }}</p>
        </div>

        <div class="card">
            <h2>Rekam Medis</h2>
            <p>{{ $jumlah_rekammedis }}</p>
        </div>

    </div>

    <div class="menu">

        <a href="/pasien">Data Pasien</a>

        <a href="/dokter">Data Dokter</a>

        <a href="/reservasi">Reservasi</a>

        <a href="/rekammedis">Rekam Medis</a>

        <a href="/laporan">Laporan</a>

    </div>

</div>

</body>
</html>