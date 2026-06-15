<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kelas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }

        .card {
            border: none;
            border-radius: 14px;
        }

        .card-header {
            background: linear-gradient(135deg, #0d6efd, #0a58ca);
            color: white;
            text-align: center;
        }

        .form-control {
            border-radius: 10px;
            padding: 10px;
        }

        .btn {
            border-radius: 10px;
        }
    </style>
</head>
<body>

<div class="container mt-5" style="max-width: 650px;">

    <div class="card shadow-lg">

        <div class="card-header">
            <h4 class="mb-0">Edit Data Kelas</h4>
            <small>Perbarui jadwal dan informasi kelas</small>
        </div>

        <div class="card-body p-4">

            <form action="{{ route('kelas.update', $kelas->id) }}" method="POST">
                @csrf
                @method('PUT')
                <input type="text" name="nama_kelas" value="{{ $kelas->nama_kelas }}">
<input type="text" name="pengajar" value="{{ $kelas->pengajar }}">
<input type="text" name="hari" value="{{ $kelas->hari }}">
<input type="text" name="jam" value="{{ $kelas->jam }}">
<input type="text" name="ruangan" value="{{ $kelas->ruangan }}">

                <!-- Nama Kelas -->
                <div class="mb-3">
                    <label class="form-label">Nama Kelas</label>
                    <input type="text"
                           name="nama_kelas"
                           class="form-control"
                           value="{{ $kelas->nama_kelas }}"
                           required>
                </div>

                <!-- Pengajar -->
                <div class="mb-3">
                    <label class="form-label">Pengajar</label>
                    <input type="text"
                           name="pengajar"
                           class="form-control"
                           value="{{ $kelas->pengajar }}"
                           required>
                </div>

                <!-- Hari -->
                <div class="mb-3">
                    <label class="form-label">Hari</label>
                    <input type="text"
                           name="hari"
                           class="form-control"
                           value="{{ $kelas->hari ?? '' }}"
                           placeholder="Contoh: Senin / Rabu / Jumat">
                </div>

                <!-- Jam -->
                <div class="mb-3">
                    <label class="form-label">Jam</label>
                    <input type="text"
                           name="jam"
                           class="form-control"
                           value="{{ $kelas->jam ?? '' }}"
                           placeholder="Contoh: 10:00 - 12:00">
                </div>

                <!-- Ruangan -->
                <div class="mb-3">
                    <label class="form-label">Ruangan</label>
                    <input type="text"
                           name="ruangan"
                           class="form-control"
                           value="{{ $kelas->ruangan ?? '' }}"
                           placeholder="Contoh: Ruang A / Online Zoom">
                </div>

                <div class="d-flex justify-content-between mt-4">

                    <a href="{{ route('kelas.index') }}" class="btn btn-secondary px-4">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-success px-4">
                        Update
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

</body>
</html>