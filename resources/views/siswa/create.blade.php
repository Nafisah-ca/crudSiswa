<!DOCTYPE html>
<html>
<head>
    <title>Tambah Siswa</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="container" style="max-width:400px; margin:auto;">
    <h2>Tambah Data Siswa</h2>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="/siswa/simpan" method="POST">
        @csrf

        <label>Nama</label>
        <input type="text" name="nama">

        <label>Umur</label>
        <input type="number" name="umur">

        <label>Nilai</label>
        <input type="number" step="0.01" name="nilai">

        <button type="submit" class="btn btn-save">Simpan</button>
        <a href="/siswa" class="btn btn-back">Kembali</a>
    </form>
</div>

</body>
</html>