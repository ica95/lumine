<!DOCTYPE html>
<html>
<head>
    <title>Laporan Reservasi</title>
</head>
<body>

<h1>Laporan Reservasi</h1>

<button onclick="window.print()">
    Cetak
</button>

<br><br>

<table border="1" cellpadding="10">

<tr>

    <th>ID</th>
    <th>Nama Pasien</th>
    <th>Nama Dokter</th>
    <th>Tanggal</th>
    <th>Jam</th>
    <th>Keluhan</th>
    <th>Status</th>

</tr>

@foreach($reservasi as $r)

<tr>

    <td>{{ $r->id_reservasi }}</td>

    <td>{{ $r->pasien->nama_pasien }}</td>

    <td>{{ $r->dokter->nama_dokter }}</td>

    <td>{{ $r->tanggal_reservasi }}</td>

    <td>{{ $r->jam_reservasi }}</td>

    <td>{{ $r->keluhan }}</td>

    <td>{{ $r->status_reservasi }}</td>

</tr>

@endforeach

</table>

</body>
</html>