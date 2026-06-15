<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Pembayaran Baru</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-[#f3f4f6] font-sans antialiased flex items-center justify-center min-h-screen p-4">

    <div class="bg-white rounded-2xl shadow-xl border border-gray-100 w-full max-w-md overflow-hidden">
        <div class="bg-amber-500 p-6 text-white flex items-center gap-4">
            <div class="p-3 bg-white/20 rounded-xl">
                <i class="fa-solid fa-wallet text-2xl"></i>
            </div>
            <div>
                <h2 class="text-xl font-bold">Input Transaksi Baru</h2>
                <p class="text-xs text-amber-100">Catat pembayaran dana masuk siswa</p>
            </div>
        </div>

        <form action="/laporan/store" method="POST" class="p-6 space-y-4">
            @csrf <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Pilih Siswa</label>
                <select name="siswa_id" required class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500">
                    <option value="">-- Pilih Siswa Pembayar --</option>
                    @foreach($listSiswa as $siswa)
                        <option value="{{ $siswa->id }}">{{ $siswa->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Nominal (Rp)</label>
                <div class="relative">
                    <span class="absolute left-3 top-3 text-gray-400 text-sm font-semibold">Rp</span>
                    <input type="number" name="nominal" required min="1000" placeholder="Contoh: 50000" 
                        class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 pl-10 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 font-semibold">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Keterangan / Catatan</label>
                <textarea name="ket" rows="3" placeholder="Contoh: Pembayaran SPP Bulan Juni" 
                    class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500"></textarea>
            </div>

            <div class="pt-2 flex gap-3">
                <a href="/dashboard" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold text-sm py-3 rounded-xl text-center transition-colors">
                    Batal
                </a>
                <button type="submit" class="flex-1 bg-amber-500 hover:bg-amber-600 text-white font-semibold text-sm py-3 rounded-xl shadow-md shadow-amber-500/20 transition-colors">
                    Simpan Transaksi
                </button>
            </div>
        </form>
    </div>

</body>
</html>
