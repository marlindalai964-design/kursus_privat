<!DOCTYPE html>
<html>
<head>
<title>Data Siswa</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
body { font-family: Arial; background:#f4f7fc; padding:30px; }
.container { max-width:1000px; margin:auto; }
.header { background:#10b981; color:white; padding:20px; border-radius:10px; margin-bottom:20px; }

table { width:100%; border-collapse:collapse; background:white; }
th,td { padding:12px; border:1px solid #ddd; text-align:center; }

.btn { padding:8px 12px; border-radius:6px; color:white; text-decoration:none; }
.add { background:#10b981; }
.edit { background:#f59e0b; }
.delete { background:#ef4444; border:none; cursor:pointer; }
</style>
</head>

<body>

<div class="container">

<div class="header">
    <h2>Data Siswa</h2>
    <a href="{{ route('siswa.create') }}" class="btn add">+ Tambah</a>
</div>

<table>
<thead>
<tr>
    <th>ID</th>
    <th>Nama</th>
    <th>Kelas</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>
@foreach($siswa as $s)
<tr>
    <td>{{ $s->id }}</td>
    <td>{{ $s->nama }}</td>
    <td>{{ $s->kelas_sekolah }}</td>
    <td>

        <a href="{{ route('siswa.edit',$s->id) }}" class="btn edit">
            Edit
        </a>

        <form action="{{ route('siswa.destroy',$s->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')

            <button class="delete">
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