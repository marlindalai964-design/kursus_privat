<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pengajar</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        body{
            background:#f4f7fc;
        }

        .header-card{
            background: linear-gradient(135deg,#4f46e5,#7c3aed);
            color:white;
            border-radius:20px;
            padding:25px;
            margin-bottom:25px;
        }

        .table-card{
            border:none;
            border-radius:20px;
            overflow:hidden;
        }

        .table thead{
            background:#4f46e5;
            color:white;
        }

        .avatar{
            width:40px;
            height:40px;
            border-radius:50%;
            background:#4f46e5;
            color:white;
            display:flex;
            align-items:center;
            justify-content:center;
            font-weight:bold;
        }

        .table tbody tr:hover{
            background:#f8f9ff;
        }

        .btn-sm{
            border-radius:10px;
        }
    </style>
</head>
<body>

<div class="container py-5">

    <div class="header-card shadow">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2>
                    <i class="fas fa-chalkboard-teacher"></i>
                    Data Pengajar
                </h2>
                <p class="mb-0">Kelola data pengajar dengan mudah.</p>
            </div>

            <a href="{{ route('pengajar.create') }}" class="btn btn-light">
                <i class="fas fa-plus"></i> Tambah Pengajar
            </a>
        </div>
    </div>

    <div class="card table-card shadow">
        <div class="card-body">

            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Mata Pelajaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($pengajars as $pengajar)
                    <tr>
                        <td>{{ $pengajar->id }}</td>

                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar">
                                    {{ strtoupper(substr($pengajar->nama,0,1)) }}
                                </div>
                                <strong>{{ $pengajar->nama }}</strong>
                            </div>
                        </td>

                        <td>
                            <span class="badge bg-primary">
                                {{ $pengajar->mata_pelajaran }}
                            </span>
                        </td>

                        <td class="d-flex gap-2">

                            <!-- Tombol Edit -->
                            <a href="{{ route('pengajar.edit', $pengajar->id) }}"
                               class="btn btn-warning btn-sm text-white">
                                <i class="fas fa-edit"></i> Edit
                            </a>

                            <!-- Tombol Hapus -->
                            <form action="{{ route('pengajar.destroy', $pengajar->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>

                            </form>

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">
                            Belum ada data pengajar.
                        </td>
                    </tr>
                @endforelse

                </tbody>

            </table>

        </div>
    </div>

</div>

</body>
</html>