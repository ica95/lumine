<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Dokter</title>
</head>
<body>

<h1>Data Dokter</h1>

<a href="/dokter/create">Tambah Dokter</a>

<br><br>

<table border="1" cellpadding="10">

    <tr>
        <th>ID</th>
        <th>Foto</th>
        <th>Nama Dokter</th>
        <th>Jadwal Praktek</th>
        <th>Aksi</th>
    </tr>

    @foreach($dokter as $d)

    <tr>

        <td>{{ $d->id_dokter }}</td>

        <td>
            <img src="{{ asset('uploads/'.$d->foto) }}" width="100">
        </td>

        <td>{{ $d->nama_dokter }}</td>

        <td>{{ $d->jadwal_praktek }}</td>

        <td>

            <a href="/dokter/edit/{{ $d->id_dokter }}">
                Edit
            </a>

            <a href="/dokter/delete/{{ $d->id_dokter }}"
            onclick="return confirm('Yakin ingin menghapus data?')">

                Hapus

            </a>

        </td>

    </tr>

    @endforeach

</table>

</body>
</html>