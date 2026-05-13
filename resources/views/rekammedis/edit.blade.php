<!DOCTYPE html>
<html>
<head>
    <title>Edit Rekam Medis</title>
</head>
<body>

<h1>Edit Rekam Medis</h1>

<form action="/rekammedis/update/{{ $rekammedis->id_rekammedis }}" method="POST">

    @csrf

    <p>Pasien</p>

    <select name="id_pasien">

        @foreach($pasien as $p)

        <option value="{{ $p->id_pasien }}"
        {{ $rekammedis->id_pasien == $p->id_pasien ? 'selected' : '' }}>

            {{ $p->nama_pasien }}

        </option>

        @endforeach

    </select>

    <p>Diagnosa</p>

    <textarea name="diagnosa">{{ $rekammedis->diagnosa }}</textarea>

    <p>Tindakan</p>

    <textarea name="tindakan">{{ $rekammedis->tindakan }}</textarea>

    <p>Tanggal Pemeriksaan</p>

    <input type="date"
    name="tanggal_pemeriksaan"
    value="{{ $rekammedis->tanggal_pemeriksaan }}">

    <br><br>

    <button type="submit">
        Update
    </button>

</form>

</body>
</html>