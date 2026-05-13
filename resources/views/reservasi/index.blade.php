<!DOCTYPE html>
<html>
<head>
    <title>Data Reservasi</title>
</head>
<body>

<h1>Data Reservasi</h1>

<a href="/reservasi/create">
    Tambah Reservasi
</a>

<br><br>

<table border="1" cellpadding="10">

<tr>

    <th>ID</th>
    <th>ID Pasien</th>
    <th>ID Dokter</th>
    <th>Tanggal</th>
    <th>Jam</th>
    <th>Keluhan</th>
    <th>Status</th>
    <th>Aksi</th>

</tr>

@foreach($reservasi as $r)

<tr>

    <td>{{ $r->id_reservasi }}</td>

    <td>{{ $r->id_pasien }}</td>

    <td>{{ $r->id_dokter }}</td>

    <td>{{ $r->tanggal_reservasi }}</td>

    <td>{{ $r->jam_reservasi }}</td>

    <td>{{ $r->keluhan }}</td>

    <td>{{ $r->status_reservasi }}</td>

    <td>

        <a href="/reservasi/edit/{{ $r->id_reservasi }}">
            Edit
        </a>
        <a href="/reservasi/delete/{{ $r->id_reservasi }}"
        onclick="return confirm('Yakin ingin menghapus data?')">

         Hapus

        </a>
    </td>

</tr>

@endforeach

</table>

</body>
</html>