<!DOCTYPE html>
<html>
<head>
<title>Data Pembayaran</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

<h2>Data Pembayaran</h2>

<a href="{{ route('pembayaran.create') }}"
class="btn btn-success mb-3">
Tambah Pembayaran
</a>

<table class="table table-bordered">

<thead>
<tr>
<th>ID</th>
<th>Nama Siswa</th>
<th>Nominal</th>
<th>Status</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

@foreach($pembayaran as $item)

<tr>

<td>{{ $item->id }}</td>
<td>{{ $item->nama_siswa }}</td>
<td>Rp {{ number_format($item->nominal,0,',','.') }}</td>
<td>{{ $item->status }}</td>

<td>

<a href="{{ route('pembayaran.edit',$item->id) }}"
class="btn btn-warning btn-sm">
Edit
</a>

<form action="{{ route('pembayaran.destroy',$item->id) }}"
method="POST"
style="display:inline">

@csrf
@method('DELETE')

<button class="btn btn-danger btn-sm">
Hapus
</button>

</form>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</body>
</html>