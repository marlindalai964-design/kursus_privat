<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kursus Privat Marlinda - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { background-color: #f3f4f6; font-family: 'Segoe UI', system-ui, sans-serif; }
        /* Style Login */
        .login-container { min-height: 100vh; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #3f3dbe 0%, #5b59d6 100%); }
        .login-card { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); width: 100%; max-width: 400px; }
        /* Style Dashboard */
        .sidebar { background-color: #3f3dbe; min-height: 100vh; color: white; display: flex; flex-direction: column; justify-content: space-between; }
        .sidebar a { color: rgba(255,255,255,0.8); text-decoration: none; padding: 12px 20px; display: block; border-radius: 5px; margin: 5px 10px; transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { background-color: rgba(255,255,255,0.15); color: white; }
        
        /* Menu Cards */
        .menu-card { background: white; border: none; border-radius: 12px; padding: 25px; text-align: center; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 4px 6px rgba(0,0,0,0.02); }
        .menu-card:hover { transform: translateY(-5px); box-shadow: 0 8px 15px rgba(63, 61, 190, 0.15); }
        .menu-card.active-siswa { border-bottom: 4px solid #3f3dbe; background-color: #f0f0ff; }
        .menu-card.active-pengajar { border-bottom: 4px solid #a855f7; background-color: #faf5ff; }
        .menu-card.active-kelas { border-bottom: 4px solid #eab308; background-color: #fefdf2; }
        .menu-card.active-transaksi { border-bottom: 4px solid #198754; background-color: #f4fbf7; }

        .data-container { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.04); border: none; }
        .table th { background-color: #f1f5f9; color: #475569; font-weight: 600; text-align: center; }
        .welcome-box { background: linear-gradient(90deg, #3f3dbe 0%, #2e2ca1 100%); color: white; border-radius: 15px; padding: 30px; margin-bottom: 30px; box-shadow: 0 6px 20px rgba(63, 61, 190, 0.15); }
    </style>
</head>
<body x-data="dashboardApp()">

    <div x-show="!isLoggedIn" class="login-container" x-transition>
        <div class="login-card">
            <div class="text-center mb-4">
                <h2 class="fw-bold text-dark">🎓 KursusPrivat</h2>
                <p class="text-muted">Silakan login untuk masuk ke sistem Marlinda</p>
            </div>
            <form @submit.prevent="prosesLogin()">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Username / Email</label>
                    <input type="text" x-model="loginForm.username" class="form-control" placeholder="Masukkan username admin" required>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">Password</label>
                    <input type="password" x-model="loginForm.password" class="form-control" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 fw-bold py-2" style="background-color: #3f3dbe;">Masuk Sekarang</button>
            </form>
        </div>
    </div>

    <div x-show="isLoggedIn" class="container-fluid" x-transition>
        <div class="row">
            <div class="col-md-2 sidebar py-3 px-0">
                <div>
                    <h4 class="text-center fw-bold mb-4 mt-2">🎓 Marlinda Privat</h4>
                    <nav class="nav flex-column">
                        <a href="#" @click.prevent="activeTab = ''" :class="activeTab === '' ? 'active' : ''">🏠 Beranda Utama</a>
                        <a href="#" @click.prevent="activeTab = 'siswa'" :class="activeTab === 'siswa' ? 'active' : ''">👨‍🎓 Data Siswa</a>
                        <a href="#" @click.prevent="activeTab = 'pengajar'" :class="activeTab === 'pengajar' ? 'active' : ''">👨‍🏫 Data Pengajar</a>
                        <a href="#" @click.prevent="activeTab = 'kelas'" :class="activeTab === 'kelas' ? 'active' : ''">🏫 Data Kelas</a>
                        <a href="#" @click.prevent="activeTab = 'transaksi'" :class="activeTab === 'transaksi' ? 'active' : ''">💰 Data Transaksi</a>
                    </nav>
                </div>
                <div class="px-2">
                    <button @click="prosesLogout()" class="btn btn-danger w-100 fw-semibold mb-3">🚪 Keluar (Logout)</button>
                </div>
            </div>

            <div class="col-md-10 p-4" style="max-height: 100vh; overflow-y: auto;">
                
                <div class="welcome-box">
                    <h1 class="fw-bold mb-1">Selamat Datang di Kursus Privat Marlinda 👋</h1>
                    <p class="mb-0 text-white-50">Sistem Informasi Manajemen Privat Terenkripsi Aman & Interaktif</p>
                </div>

                <p class="text-muted fw-semibold mb-3"><i class="text-warning">🔒 Mode Privat Aktif:</i> Silakan klik salah satu menu di bawah ini untuk melihat dan mengelola data.</p>

                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <div class="menu-card" :class="activeTab === 'siswa' ? 'active-siswa' : ''" @click="activeTab = 'siswa'">
                            <h2 class="mb-2">👨‍🎓</h2>
                            <h5 class="fw-bold text-dark mb-1">Data Siswa</h5>
                            <span class="badge bg-primary text-white" x-text="listSiswa.length + ' Orang'"></span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="menu-card" :class="activeTab === 'pengajar' ? 'active-pengajar' : ''" @click="activeTab = 'pengajar'">
                            <h2 class="mb-2">👨‍🏫</h2>
                            <h5 class="fw-bold text-dark mb-1">Data Pengajar</h5>
                            <span class="badge bg-purple text-white" style="background-color: #a855f7;" x-text="listPengajar.length + ' Pengajar'"></span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="menu-card" :class="activeTab === 'kelas' ? 'active-kelas' : ''" @click="activeTab = 'kelas'">
                            <h2 class="mb-2">🏫</h2>
                            <h5 class="fw-bold text-dark mb-1">Data Kelas</h5>
                            <span class="badge bg-warning text-dark" x-text="listKelas.length + ' Kelas'"></span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="menu-card" :class="activeTab === 'transaksi' ? 'active-transaksi' : ''" @click="activeTab = 'transaksi'">
                            <h2 class="mb-2">💰</h2>
                            <h5 class="fw-bold text-dark mb-1">Data Transaksi</h5>
                            <span class="badge bg-success text-white" x-text="listTransaksi.length + ' Catatan'"></span>
                        </div>
                    </div>
                </div>

                <div x-show="activeTab === 'siswa'" class="data-container" x-transition>
                    <h4 class="fw-bold mb-3 text-primary">👨‍🎓 Pengelolaan Data Siswa</h4>
                    <div class="row g-3 mb-4 bg-light p-3 rounded-3">
                        <div class="col-md-3">
                            <input type="text" x-model="siswaForm.nama" class="form-control" placeholder="Nama Lengkap">
                        </div>
                        <div class="col-md-2">
                            <input type="date" x-model="siswaForm.tglLahir" class="form-control">
                        </div>
                        <div class="col-md-2">
                            <select x-model="siswaForm.gender" class="form-select">
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select x-model="siswaForm.tingkat" class="form-select">
                                <option value="SD">SD</option>
                                <option value="SMP">SMP</option>
                                <option value="SMA">SMA</option>
                                <option value="Umum">Umum</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <input type="text" x-model="siswaForm.wali" class="form-control" placeholder="Orang Tua / Wali">
                        </div>
                        <div class="col-md-12 text-end">
                            <button type="button" @click="simpanSiswa()" class="btn btn-primary fw-semibold px-4" x-text="siswaForm.id ? 'Simpan Perubahan' : '+ Tambah Siswa'"></button>
                        </div>
                    </div>
                    
                    <table class="table table-hover table-bordered align-middle">
                        <thead>
                            <tr>
                                <th>Nama Siswa</th>
                                <th>Tanggal Lahir</th>
                                <th>Jenis Kelamin</th>
                                <th>Tingkat</th>
                                <th>Orang Tua / Wali</th>
                                <th style="width: 150px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="(item, index) in listSiswa" :key="index">
                                <tr class="text-center">
                                    <td class="text-start ps-3 fw-semibold text-dark" x-text="item.nama"></td>
                                    <td x-text="item.tglLahir"></td>
                                    <td x-text="item.gender"></td>
                                    <td><span class="badge bg-secondary px-2" x-text="item.tingkat"></span></td>
                                    <td class="text-start ps-3" x-text="item.wali"></td>
                                    <td>
                                        <button type="button" @click="editSiswa(item, index)" class="btn btn-warning btn-sm fw-semibold text-dark me-1">Edit</button>
                                        <button type="button" @click="hapusSiswa(index)" class="btn btn-danger btn-sm fw-semibold">Hapus</button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <div x-show="activeTab === 'pengajar'" class="data-container" x-transition>
                    <h4 class="fw-bold mb-3" style="color: #a855f7;">👨‍🏫 Pengelolaan Data Pengajar</h4>
                    <div class="row g-3 mb-4 bg-light p-3 rounded-3">
                        <div class="col-md-3">
                            <input type="text" x-model="pengajarForm.nama" class="form-control" placeholder="Nama Pengajar">
                        </div>
                        <div class="col-md-2">
                            <select x-model="pengajarForm.mapel" class="form-select">
                                <option value="">-- Pilih Mapel --</option>
                                <template x-for="mapel in daftarMapel">
                                    <option :value="mapel" x-text="mapel"></option>
                                </template>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <input type="text" x-model="pengajarForm.kontak" class="form-control" placeholder="No Telepon/WA">
                        </div>
                        <div class="col-md-3">
                            <select x-model="pengajarForm.lulusan" class="form-select">
                                <option value="">-- Pendidikan Terakhir --</option>
                                <option value="S1 Pendidikan Matematika UI">S1 Pendidikan Matematika UI</option>
                                <option value="S1 Biologi Murni ITB">S1 Biologi Murni ITB</option>
                                <option value="S1 Biologi">S1 Biologi</option>
                                <option value="S1 Fisika">S1 Fisika</option>
                                <option value="S1 Kimia">S1 Kimia</option>
                                <option value="S1 Pendidikan (Umum)">S1 Pendidikan (Umum)</option>
                                <option value="S1 Sains/Murni (Umum)">S1 Sains/Murni (Umum)</option>
                                <option value="S2 Magister">S2 Magister</option>
                                <option value="SMA/SMK Sederajat">SMA / SMK Sederajat</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select x-model="pengajarForm.status" class="form-select">
                                <option value="Aktif">Aktif</option>
                                <option value="Cuti">Cuti</option>
                            </select>
                        </div>
                        <div class="col-md-12 text-end">
                            <button type="button" @click="simpanPengajar()" class="btn text-white fw-semibold px-4" style="background-color: #a855f7;" x-text="pengajarForm.id ? 'Simpan Perubahan' : '+ Tambah Pengajar'"></button>
                        </div>
                    </div>

                    <table class="table table-hover table-bordered align-middle">
                        <thead>
                            <tr>
                                <th>Nama Pengajar</th>
                                <th>Mata Pelajaran</th>
                                <th>No. Kontak</th>
                                <th>Lulusan / Universitas</th>
                                <th>Status Kerja</th>
                                <th style="width: 150px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="(item, index) in listPengajar" :key="index">
                                <tr class="text-center">
                                    <td class="text-start ps-3 fw-semibold text-dark" x-text="item.nama"></td>
                                    <td x-text="item.mapel" class="text-capitalize text-primary fw-semibold"></td>
                                    <td x-text="item.kontak"></td>
                                    <td x-text="item.lulusan"></td>
                                    <td><span :class="item.status === 'Aktif' ? 'badge bg-success' : 'badge bg-warning text-dark'" x-text="item.status"></span></td>
                                    <td>
                                        <button type="button" @click="editPengajar(item, index)" class="btn btn-warning btn-sm fw-semibold text-dark me-1">Edit</button>
                                        <button type="button" @click="hapusPengajar(index)" class="btn btn-danger btn-sm fw-semibold">Hapus</button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <div x-show="activeTab === 'kelas'" class="data-container" x-transition>
                    <h4 class="fw-bold mb-3" style="color: #eab308;">🏫 Pengelolaan Data Kelas</h4>
                    <div class="row g-3 mb-4 bg-light p-3 rounded-3">
                        <div class="col-md-3">
                            <select x-model="kelasForm.nama" class="form-select">
                                <option value="">-- Pilih Nama Kelas Privat --</option>
                                <template x-for="namaKelas in daftarPilihanKelas">
                                    <option :value="namaKelas" x-text="namaKelas"></option>
                                </template>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select x-model="kelasForm.ruangan" class="form-select">
                                <option value="">-- Pilih Ruangan --</option>
                                <template x-for="ruang in daftarRuangan">
                                    <option :value="ruang" x-text="ruang"></option>
                                </template>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <input type="text" x-model="kelasForm.hari" class="form-control" placeholder="Hari (e.g. Senin)">
                        </div>
                        <div class="col-md-2">
                            <input type="text" x-model="kelasForm.jam" class="form-control" placeholder="Jam (e.g. 14:00)">
                        </div>
                        <div class="col-md-3">
                            <select x-model="kelasForm.metode" class="form-select">
                                <option value="Tatap Muka (Offline)">Tatap Muka (Offline)</option>
                                <option value="Online (Zoom)">Online (Zoom)</option>
                            </select>
                        </div>
                        <div class="col-md-12 text-end">
                            <button type="button" @click="simpanKelas()" class="btn text-white fw-semibold px-4" style="background-color: #eab308;" x-text="kelasForm.id ? 'Simpan Perubahan' : '+ Tambah Kelas'"></button>
                        </div>
                    </div>

                    <table class="table table-hover table-bordered align-middle">
                        <thead>
                            <tr>
                                <th>Nama Kelas</th>
                                <th>Ruangan</th>
                                <th>Hari</th>
                                <th>Jam Operasional</th>
                                <th>Metode Belajar</th>
                                <th style="width: 150px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="(item, index) in listKelas" :key="index">
                                <tr class="text-center">
                                    <td x-text="item.nama" class="fw-semibold text-dark text-start ps-3"></td>
                                    <td x-text="item.ruangan" class="text-primary fw-semibold"></td>
                                    <td x-text="item.hari" class="text-capitalize"></td>
                                    <td x-text="item.jam"></td>
                                    <td>
                                        <span :class="item.metode.includes('Offline') ? 'badge bg-success text-white px-3 py-2 fs-6' : 'badge bg-primary text-white px-3 py-2 fs-6'" x-text="item.metode"></span>
                                    </td>
                                    <td>
                                        <button type="button" @click="editKelas(item, index)" class="btn btn-warning btn-sm fw-semibold text-dark me-1">Edit</button>
                                        <button type="button" @click="hapusKelas(index)" class="btn btn-danger btn-sm fw-semibold">Hapus</button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <div x-show="activeTab === 'transaksi'" class="data-container" x-transition>
                    <h4 class="fw-bold mb-3 text-success">💰 Pengelolaan Data Transaksi</h4>
                    <div class="row g-3 mb-4 bg-light p-3 rounded-3">
                        <div class="col-md-3">
                            <input type="text" x-model="transaksiForm.siswa" class="form-control" placeholder="Nama Siswa">
                        </div>
                        <div class="col-md-2">
                            <input type="date" x-model="transaksiForm.tanggal" class="form-control">
                        </div>
                        <div class="col-md-2">
                            <input type="number" x-model="transaksiForm.nominal" class="form-control" placeholder="Nominal (Contoh: 1500000)">
                        </div>
                        <div class="col-md-2">
                            <select x-model="transaksiForm.metode" class="form-select">
                                <option value="Transfer Bank">Transfer Bank</option>
                                <option value="Tunai / Cash">Tunai / Cash</option>
                                <option value="E-Wallet">E-Wallet</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select x-model="transaksiForm.status" class="form-select">
                                <option value="Lunas">Lunas</option>
                                <option value="Belum Bayar">Belum Bayar</option>
                            </select>
                        </div>
                        <div class="col-md-12 text-end">
                            <button type="button" @click="simpanTransaksi()" class="btn btn-success fw-semibold px-4" x-text="transaksiForm.id ? 'Simpan Perubahan' : '+ Catat Transaksi'"></button>
                        </div>
                    </div>

                    <table class="table table-hover table-bordered align-middle">
                        <thead>
                            <tr>
                                <th>Nama Siswa</th>
                                <th>Tanggal Pembayaran</th>
                                <th>Nominal Pembayaran</th>
                                <th>Metode Transaksi</th>
                                <th>Status Administrasi</th>
                                <th style="width: 150px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="(item, index) in listTransaksi" :key="index">
                                <tr class="text-center">
                                    <td class="text-start ps-3 fw-semibold" x-text="item.siswa"></td>
                                    <td x-text="item.tanggal"></td>
                                    <td :class="item.status === 'Lunas' ? 'text-success fw-bold' : 'text-danger fw-bold'" 
                                        x-text="'Rp ' + Number(item.nominal).toLocaleString('id-ID')"></td>
                                    <td x-text="item.metode"></td>
                                    <td><span :class="item.status === 'Lunas' ? 'badge bg-success' : 'badge bg-danger'" x-text="item.status"></span></td>
                                    <td>
                                        <button type="button" @click="editTransaksi(item, index)" class="btn btn-warning btn-sm fw-semibold text-dark me-1">Edit</button>
                                        <button type="button" @click="hapusTransaksi(index)" class="btn btn-danger btn-sm fw-semibold">Hapus</button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

    <script>
        function dashboardApp() {
            return {
                isLoggedIn: false,
                loginForm: { username: '', password: '' },
                activeTab: '',

                daftarMapel: ['Matematika', 'Biologi', 'Fisika', 'Kimia', 'Bahasa Inggris', 'Bahasa Indonesia'],
                daftarPilihanKelas: [
                    'Kelas Matematika (SD)', 'Kelas Matematika (SMP)', 'Kelas Matematika (SMA)',
                    'Kelas Biologi (SMA)', 'Kelas Fisika (SMA)', 'Kelas Kimia (SMA)',
                    'Kelas Bahasa Inggris (Anak-Anak)', 'Kelas Bahasa Inggris (Percakapan)', 'Kelas Bahasa Inggris (TOEFL)'
                ],
                daftarRuangan: ['Ruang Al-Khawarizmi', 'Ruang Einstein', 'Ruang Newton', 'Ruang Galileo', 'Ruang VIP Marlinda'],

                // 1. DATA SISWA
                listSiswa: [
                    { nama: 'Marlin', tglLahir: '2008-05-14', gender: 'Laki-laki', tingkat: 'SMA', wali: 'Siti Aminah' },
                    { nama: 'Zul', tglLahir: '2010-10-20', gender: 'Laki-laki', tingkat: 'SMP', wali: 'Budi Santoso' }
                ],
                
                // 2. DATA PENGAJAR
                listPengajar: [
                    { nama: 'Andro', mapel: 'Matematika', kontak: '08123456789', lulusan: 'S1 Pendidikan Matematika UI', status: 'Aktif' },
                    { nama: 'Zulhaidi', mapel: 'Biologi', kontak: '08567890123', lulusan: 'S1 Biologi Murni ITB', status: 'Aktif' }
                ],
                
                // 3. DATA KELAS
                listKelas: [
                    { nama: 'Kelas Matematika (SMA)', ruangan: 'Ruang Einstein', hari: 'Senin', jam: '08.00-10.00', metode: 'Tatap Muka (Offline)' },
                    { nama: 'Kelas Biologi (SMA)', ruangan: 'Ruang Al-Khawarizmi', hari: 'Selasa', jam: '10.00-12.00', metode: 'Online (Zoom)' }
                ],
                
                // 4. DATA TRANSAKSI
                listTransaksi: [
                    { siswa: 'Marlin', tanggal: '2026-06-14', nominal: 1250000, metode: 'Transfer Bank', status: 'Lunas' },
                    { siswa: 'vina', tanggal: '2026-06-09', nominal: 1300000, metode: 'Transfer Bank', status: 'Lunas' }
                ],

                // Form States
                siswaForm: { id: null, nama: '', tglLahir: '', gender: 'Laki-laki', tingkat: 'SMA', wali: '' },
                pengajarForm: { id: null, nama: '', mapel: '', kontak: '', lulusan: '', status: 'Aktif' },
                kelasForm: { id: null, nama: '', ruangan: '', hari: '', jam: '', metode: 'Tatap Muka (Offline)' },
                transaksiForm: { id: null, siswa: '', tanggal: '', nominal: '', metode: 'Transfer Bank', status: 'Lunas' },

                editIdxSiswa: null, editIdxPengajar: null, editIdxKelas: null, editIdxTransaksi: null,

                prosesLogin() {
                    this.isLoggedIn = true;
                    this.loginForm = { username: '', password: '' };
                },
                prosesLogout() {
                    if(confirm('Apakah Anda yakin ingin keluar?')) {
                        this.isLoggedIn = false;
                        this.activeTab = '';
                    }
                },

                // CRUD SISWA
                simpanSiswa() {
                    if(!this.siswaForm.nama || !this.siswaForm.tglLahir || !this.siswaForm.wali) return alert('Mohon lengkapi data!');
                    let data = { nama: this.siswaForm.nama, tglLahir: this.siswaForm.tglLahir, gender: this.siswaForm.gender, tingkat: this.siswaForm.tingkat, wali: this.siswaForm.wali };
                    if(this.siswaForm.id !== null) { this.listSiswa[this.editIdxSiswa] = data; } else { this.listSiswa.push(data); }
                    this.siswaForm = { id: null, nama: '', tglLahir: '', gender: 'Laki-laki', tingkat: 'SMA', wali: '' };
                },
                editSiswa(item, index) {
                    this.editIdxSiswa = index;
                    this.siswaForm = { id: true, nama: item.nama, tglLahir: item.tglLahir, gender: item.gender, tingkat: item.tingkat, wali: item.wali };
                },
                hapusSiswa(index) { if(confirm('Hapus siswa ini?')) this.listSiswa.splice(index, 1); },

                // CRUD PENGAJAR
                simpanPengajar() {
                    if(!this.pengajarForm.nama || !this.pengajarForm.mapel || !this.pengajarForm.kontak) return alert('Mohon lengkapi data!');
                    let data = { nama: this.pengajarForm.nama, mapel: this.pengajarForm.mapel, kontak: this.pengajarForm.kontak, lulusan: this.pengajarForm.lulusan || '-', status: this.pengajarForm.status };
                    if(this.pengajarForm.id !== null) { this.listPengajar[this.editIdxPengajar] = data; } else { this.listPengajar.push(data); }
                    this.pengajarForm = { id: null, nama: '', mapel: '', kontak: '', lulusan: '', status: 'Aktif' };
                },
                editPengajar(item, index) {
                    this.editIdxPengajar = index;
                    this.pengajarForm = { id: true, nama: item.nama, mapel: item.mapel, kontak: item.kontak, lulusan: item.lulusan, status: item.status };
                },
                hapusPengajar(index) { if(confirm('Hapus pengajar ini?')) this.listPengajar.splice(index, 1); },

                // CRUD KELAS
                simpanKelas() {
                    if(!this.kelasForm.nama || !this.kelasForm.ruangan || !this.kelasForm.hari) return alert('Mohon lengkapi data!');
                    let data = { nama: this.kelasForm.nama, ruangan: this.kelasForm.ruangan, hari: this.kelasForm.hari, jam: this.kelasForm.jam || '00:00', metode: this.kelasForm.metode };
                    if(this.kelasForm.id !== null) { this.listKelas[this.editIdxKelas] = data; } else { this.listKelas.push(data); }
                    this.kelasForm = { id: null, nama: '', ruangan: '', hari: '', jam: '', metode: 'Tatap Muka (Offline)' };
                },
                editKelas(item, index) {
                    this.editIdxKelas = index;
                    this.kelasForm = { id: true, nama: item.nama, ruangan: item.ruangan, hari: item.hari, jam: item.jam, metode: item.metode };
                },
                hapusKelas(index) { if(confirm('Hapus kelas ini?')) this.listKelas.splice(index, 1); },

                // CRUD TRANSAKSI
                simpanTransaksi() {
                    if(!this.transaksiForm.siswa || !this.transaksiForm.nominal || !this.transaksiForm.tanggal) return alert('Mohon isi semua field utama!');
                    let data = { 
                        siswa: this.transaksiForm.siswa, 
                        tanggal: this.transaksiForm.tanggal, 
                        nominal: Number(this.transaksiForm.nominal), 
                        metode: this.transaksiForm.metode, 
                        status: this.transaksiForm.status 
                    };
                    if(this.transaksiForm.id !== null) {
                        this.listTransaksi[this.editIdxTransaksi] = data;
                    } else {
                        this.listTransaksi.push(data);
                    }
                    this.transaksiForm = { id: null, siswa: '', tanggal: '', nominal: '', metode: 'Transfer Bank', status: 'Lunas' };
                },
                editTransaksi(item, index) {
                    this.editIdxTransaksi = index;
                    this.transaksiForm = { id: true, siswa: item.siswa, tanggal: item.tanggal, nominal: item.nominal, metode: item.metode, status: item.status };
                },
                hapusTransaksi(index) { if(confirm('Hapus catatan transaksi ini?')) this.listTransaksi.splice(index, 1); }
            }
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>