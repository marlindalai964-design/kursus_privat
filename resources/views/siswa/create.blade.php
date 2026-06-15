<!DOCTYPE html>
<html>
<head>
<title>Tambah Siswa</title>
</head>
<body>

<h2>Tambah Siswa</h2>

<form action="{{ route('siswa.store') }}" method="POST">
@csrf

<input type="text" name="nama" placeholder="Nama"><br><br>
<input type="text" name="kelas_sekolah" placeholder="Kelas"><br><br>

<button type="submit">Simpan</button>
<a href="{{ route('siswa.index') }}">Kembali</a>

</form>

</body>
</html>