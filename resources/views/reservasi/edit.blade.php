<!DOCTYPE html>
<html>
<head>
    <title>Edit Reservasi</title>
</head>
<body>

<h1>Edit Reservasi</h1>

<form action="/reservasi/update/{{ $reservasi->id_reservasi }}" method="POST">

    @csrf

    <p>Pasien</p>

    <select name="id_pasien">

        @foreach($pasien as $p)

        <option value="{{ $p->id_pasien }}"
        {{ $reservasi->id_pasien == $p->id_pasien ? 'selected' : '' }}>

            {{ $p->nama_pasien }}

        </option>

        @endforeach

    </select>

    <p>Dokter</p>

    <select name="id_dokter">

        @foreach($dokter as $d)

        <option value="{{ $d->id_dokter }}"
        {{ $reservasi->id_dokter == $d->id_dokter ? 'selected' : '' }}>

            {{ $d->nama_dokter }}

        </option>

        @endforeach

    </select>

    <p>Tanggal Reservasi</p>

    <input type="date"
    name="tanggal_reservasi"
    value="{{ $reservasi->tanggal_reservasi }}">

    <p>Jam Reservasi</p>

    <input type="time"
    name="jam_reservasi"
    value="{{ $reservasi->jam_reservasi }}">

    <p>Keluhan</p>

    <textarea name="keluhan">{{ $reservasi->keluhan }}</textarea>

    <p>Status Reservasi</p>

    <select name="status_reservasi">

        <option value="Menunggu"
        {{ $reservasi->status_reservasi == 'Menunggu' ? 'selected' : '' }}>
            Menunggu
        </option>

        <option value="Diterima"
        {{ $reservasi->status_reservasi == 'Diterima' ? 'selected' : '' }}>
            Diterima
        </option>

        <option value="Selesai"
        {{ $reservasi->status_reservasi == 'Selesai' ? 'selected' : '' }}>
            Selesai
        </option>

    </select>

    <br><br>

    <button type="submit">
        Update
    </button>

</form>

</body>
</html>