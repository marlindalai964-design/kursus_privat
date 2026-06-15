<!DOCTYPE html>
<html>
<head>
<title>Edit Siswa</title>
</head>
<body>

<h2>Edit Siswa</h2>

<form action="{{ route('siswa.update',$siswa->id) }}" method="POST">
@csrf
@method('PUT')

<input type="text" name="nama" value="{{ $siswa->nama }}"><br><br>
<input type="text" name="kelas_sekolah" value="{{ $siswa->kelas_sekolah }}"><br><br>

<button type="submit">Update</button>
<a href="{{ route('siswa.index') }}">Kembali</a>

</form>

</body>
</html>