<!DOCTYPE html>
<html>
<head>
    <title>Data Rekam Medis</title>
</head>
<body>

<h1>Data Rekam Medis</h1>

<a href="/rekammedis/create">
    Tambah Rekam Medis
</a>

<br><br>

<table border="1" cellpadding="10">

<tr>

    <th>ID</th>
    <th>ID Pasien</th>
    <th>Diagnosa</th>
    <th>Tindakan</th>
    <th>Tanggal Pemeriksaan</th>
    <th>Aksi</th>

</tr>

@foreach($rekammedis as $r)

<tr>

    <td>{{ $r->id_rekammedis }}</td>

    <td>{{ $r->id_pasien }}</td>

    <td>{{ $r->diagnosa }}</td>

    <td>{{ $r->tindakan }}</td>

    <td>{{ $r->tanggal_pemeriksaan }}</td>

    <td>

        <a href="/rekammedis/edit/{{ $r->id_rekammedis }}">
            Edit
        </a>

        <a href="/rekammedis/delete/{{ $r->id_rekammedis }}"
        onclick="return confirm('Yakin ingin menghapus data?')">

            Hapus

        </a>

    </td>

</tr>

@endforeach

</table>

</body>
</html>