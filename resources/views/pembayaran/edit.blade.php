<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Pembayaran</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:#f4f7fc;
    padding:30px;
}

.container{
    max-width:1200px;
    margin:auto;
}

.header{
    background:linear-gradient(135deg,#3b82f6,#2563eb);
    color:white;
    padding:25px;
    border-radius:20px;
    margin-bottom:25px;
    box-shadow:0 10px 25px rgba(0,0,0,.1);
}

.header h1{
    margin-bottom:8px;
}

.toolbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
    flex-wrap:wrap;
    gap:10px;
}

.btn{
    text-decoration:none;
    color:white;
    padding:12px 20px;
    border-radius:12px;
    font-weight:bold;
}

.btn-add{
    background:#3b82f6;
}

.btn-back{
    background:#6b7280;
}

.info-card{
    background:white;
    padding:20px;
    border-radius:15px;
    margin-bottom:20px;
    box-shadow:0 5px 15px rgba(0,0,0,.08);
}

.info-card h2{
    color:#2563eb;
}

.table-card{
    background:white;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
}

table{
    width:100%;
    border-collapse:collapse;
}

thead{
    background:#2563eb;
    color:white;
}

th,td{
    padding:15px;
    text-align:center;
}

tbody tr:nth-child(even){
    background:#f8fafc;
}

tbody tr:hover{
    background:#eff6ff;
}

.badge-lunas{
    background:#10b981;
    color:white;
    padding:6px 12px;
    border-radius:20px;
    font-size:13px;
}

.badge-belum{
    background:#ef4444;
    color:white;
    padding:6px 12px;
    border-radius:20px;
    font-size:13px;
}

.action{
    text-decoration:none;
    color:white;
    padding:8px 12px;
    border-radius:8px;
    margin:0 3px;
}

.edit{
    background:#f59e0b;
}

.delete{
    background:#ef4444;
}

.success-alert{
    background:#dcfce7;
    color:#166534;
    padding:15px;
    border-radius:10px;
    margin-bottom:15px;
}

</style>
</head>
<body>

<div class="container">

    <div class="header">
        <h1>
            <i class="fas fa-money-bill-wave"></i>
            Data Pembayaran
        </h1>

        <p>Kelola transaksi pembayaran siswa kursus privat.</p>
    </div>

    @if(session('success'))
        <div class="success-alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="toolbar">

        <a href="/dashboard" class="btn btn-back">
            <i class="fas fa-home"></i>
            Dashboard
        </a>

        <a href="{{ route('pembayaran.create') }}"
           class="btn btn-add">
            <i class="fas fa-plus"></i>
            Tambah Pembayaran
        </a>

    </div>

    <div class="info-card">
        <h2>
            Total Transaksi :
            {{ count($pembayaran) }}
        </h2>
    </div>

    <div class="table-card">

        <table>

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

            @forelse($pembayaran as $item)

                <tr>

                    <td>{{ $item->id }}</td>

                    <td>
                        {{ $item->nama_siswa }}
                    </td>

                    <td>
                        Rp {{ number_format($item->nominal,0,',','.') }}
                    </td>

                    <td>

                        @if($item->status == 'Lunas')

                            <span class="badge-lunas">
                                Lunas
                            </span>

                        @else

                            <span class="badge-belum">
                                Belum Lunas
                            </span>

                        @endif

                    </td>

                    <td>

                        <a href="{{ route('pembayaran.edit',$item->id) }}"
                           class="action edit">
                            <i class="fas fa-edit"></i>
                        </a>

                        <form action="{{ route('pembayaran.destroy',$item->id) }}"
                              method="POST"
                              style="display:inline;">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="action delete"
                                    style="border:none;cursor:pointer;"
                                    onclick="return confirm('Yakin ingin menghapus data ini?')">

                                <i class="fas fa-trash"></i>

                            </button>

                        </form>

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="5">
                        Belum ada data pembayaran
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

</body>
</html>