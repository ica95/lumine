<!DOCTYPE html>
<html>
<head>
    <title>Tambah Rekam Medis</title>
</head>
<body>

<h1>Tambah Rekam Medis</h1>

<form action="/rekammedis/store" method="POST">

    @csrf

    <p>Pasien</p>

    <select name="id_pasien">

        @foreach($pasien as $p)

        <option value="{{ $p->id_pasien }}">
            {{ $p->nama_pasien }}
        </option>

        @endforeach

    </select>

    <p>Diagnosa</p>
    <textarea name="diagnosa"></textarea>

    <p>Tindakan</p>
    <textarea name="tindakan"></textarea>

    <p>Tanggal Pemeriksaan</p>
    <input type="date" name="tanggal_pemeriksaan">

    <br><br>

    <button type="submit">
        Simpan
    </button>

</form>

</body>
</html>