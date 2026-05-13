<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Dokter</title>
</head>
<body>

<h1>Tambah Data Dokter</h1>

@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="/dokter/store" method="POST" enctype="multipart/form-data">

    @csrf

    <p>Nama Dokter</p>
    <input type="text" name="nama_dokter">

    <p>Jadwal Praktek</p>
    <input type="text" name="jadwal_praktek">

    <p>Foto Dokter</p>
    <input type="file" name="foto">

    <br><br>

    <button type="submit">
        Simpan
    </button>

</form>

</body>
</html>