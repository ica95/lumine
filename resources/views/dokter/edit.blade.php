<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Dokter</title>
</head>
<body>

<h1>Edit Data Dokter</h1>

@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="/dokter/update/{{ $dokter->id_dokter }}" method="POST">

    @csrf

    <p>Nama Dokter</p>
    <input type="text"
    name="nama_dokter"
    value="{{ $dokter->nama_dokter }}">

    <p>Jadwal Praktek</p>
    <input type="text"
    name="jadwal_praktek"
    value="{{ $dokter->jadwal_praktek }}">

    <br><br>

    <button type="submit">
        Update
    </button>

</form>

</body>
</html>