<!DOCTYPE html>
<html>
<head>
<title>Tambah Pembayaran</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
<div class="card p-4">

<h2>Tambah Pembayaran</h2>

<form action="{{ route('pembayaran.store') }}" method="POST">

@csrf

<div class="mb-3">
<label>Nama Siswa</label>
<input type="text" name="nama_siswa" class="form-control">
</div>

<div class="mb-3">
<label>Nominal</label>
<input type="number" name="nominal" class="form-control">
</div>

<div class="mb-3">
<label>Status</label>
<select name="status" class="form-control">
    <option value="Lunas">Lunas</option>
    <option value="Belum Lunas">Belum Lunas</option>
</select>
</div>

<button class="btn btn-success">Simpan</button>

<a href="{{ route('pembayaran.index') }}"
class="btn btn-secondary">
Kembali
</a>

</form>

</div>
</div>

</body>
</html>