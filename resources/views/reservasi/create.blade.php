<!DOCTYPE html>
<html>
<head>
    <title>Tambah Reservasi</title>
</head>
<body>

<h1>Tambah Reservasi</h1>

<form action="/reservasi/store" method="POST">

    @csrf

    <p>Pasien</p>

    <select name="id_pasien">

        @foreach($pasien as $p)

        <option value="{{ $p->id_pasien }}">
            {{ $p->nama_pasien }}
        </option>

        @endforeach

    </select>

    <p>Dokter</p>

    <select name="id_dokter">

        @foreach($dokter as $d)

        <option value="{{ $d->id_dokter }}">
            {{ $d->nama_dokter }}
        </option>

        @endforeach

    </select>

    <p>Tanggal Reservasi</p>
    <input type="date" name="tanggal_reservasi">

    <p>Jam Reservasi</p>
    <input type="time" name="jam_reservasi">

    <p>Keluhan</p>
    <textarea name="keluhan"></textarea>

    <br><br>

    <button type="submit">
        Simpan
    </button>

</form>

</body>
</html>