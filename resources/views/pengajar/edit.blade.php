<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengajar</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }

        .card {
            border: none;
            border-radius: 12px;
        }

        .card-header {
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
        }
    </style>
</head>
<body>

<div class="container mt-5" style="max-width: 600px;">

    <div class="card shadow">

        <div class="card-header bg-primary text-white text-center">
            <h4 class="mb-0">Edit Data Pengajar</h4>
        </div>

        <div class="card-body p-4">

            <form action="{{ route('pengajar.update', $pengajar->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Pengajar</label>
                    <input type="text"
                           name="nama"
                           class="form-control form-control-lg"
                           value="{{ $pengajar->nama }}"
                           placeholder="Masukkan nama pengajar">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Mata Pelajaran</label>
                    <input type="text"
                           name="mata_pelajaran"
                           class="form-control form-control-lg"
                           value="{{ $pengajar->mata_pelajaran }}"
                           placeholder="Contoh: Biologi, Matematika">
                </div>

                <div class="d-flex justify-content-between mt-4">

                    <a href="{{ route('pengajar.index') }}"
                       class="btn btn-secondary px-4">
                        Kembali
                    </a>

                    <button type="submit"
                            class="btn btn-success px-4">
                        Update Data
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

</body>
</html>