<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lengkapi Data Pasien</title>
</head>
<body>

<h1>Lengkapi Data Pasien</h1>

@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="/pasien/update/{{ $pasien->id_pasien }}" method="POST">
    @csrf

    <!-- TAMPIL NAMA -->
    <p>Nama Pasien</p>
    <input type="text" value="{{ $pasien->nama_pasien }}" readonly>

    <!-- TANGGAL LAHIR -->
    <p>Tanggal Lahir</p>
    <input type="date" name="tanggal_lahir"
    value="{{ $pasien->tanggal_lahir }}">

    <!-- ALAMAT -->
    <p>Alamat</p>
    <input type="text" name="alamat"
    value="{{ $pasien->alamat }}">

    <!-- PEKERJAAN -->
    <p>Pekerjaan</p>
    <input type="text" name="pekerjaan"
    value="{{ $pasien->pekerjaan }}">

    <!-- NO WHATSAPP -->
    <p>No WhatsApp</p>
    <input type="text" name="no_whatsapp"
    value="{{ $pasien->no_whatsapp }}">

    <br><br>

    <button type="submit">Simpan</button>

</form>

</body>
</html>