@extends('layouts.dashboard')

@section('title', 'Beranda')

{{-- Untuk kebutuhan Chart.js (hanya jika masih ada chart lain yang digunakan) --}}
@push('scripts')
    <script src="{{ asset('sbadmin/vendor/chart.js/Chart.min.js') }}"></script>
@endpush

@section('content')

    <style>
        .cardb {
            transition: transform 0.3s ease;
        }

        /* Efek hover pada seluruh card */
        .cardb:hover {
            transform: translateY(-5%);
        }

        .cardb-beranda {
            transition: transform 0.3s ease;
        }

        /* Efek hover pada seluruh card */
        .cardb-beranda:hover {
            transform: translateY(-5%);
        }

        /* Judul h3: default biru */
        .cardb-beranda .brd {
            color: #007bff;
            /* biru awal */
            transition: color 0.3s ease;
        }

        /* Saat hover card: ubah h3 jadi hitam */
        .cardb-beranda:hover .brd {
            color: #777;
            /* hitam saat hover */
        }

        /* Teks di dalam body: default hitam */
        .cardb-beranda .card-body h4,
        .cardb-beranda .card-body p {
            color: #777;
            transition: color 0.3s ease;
        }

        /* Saat hover card: ubah teks di body jadi biru */
        .cardb-beranda:hover .card-body h4,
        .cardb-beranda:hover .card-body p {
            color: #007bff;
        }

        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            visibility: hidden;
            opacity: 0;
            transition: visibility 0s, opacity 0.3s ease-in-out;
        }

        .modal-overlay.show {
            visibility: visible;
            opacity: 1;
        }

        .modal-content {
            background-color: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            width: 90%;
            max-width: 500px;
            transform: translateY(-20px);
            transition: transform 0.3s ease-in-out;
        }

        .modal-overlay.show .modal-content {
            transform: translateY(0);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .modal-header h5 {
            margin: 0;
            font-size: 1.25rem;
            color: #333;
        }

        .modal-close-button {
            background: none;
            border: none;
            font-size: 1.5rem;
            color: #aaa;
            cursor: pointer;
        }

        .modal-close-button:hover {
            color: #777;
        }

        .modal-body textarea {
            width: 100%;
            min-height: 100px;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 10px;
            font-size: 0.9rem;
            resize: vertical;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            padding-top: 20px;
            border-top: 1px solid #eee;
            margin-top: 20px;
        }

        .modal-footer button {
            padding: 8px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
        }

        .modal-footer .btn-secondary {
            background-color: #6c757d;
            color: #fff;
            border: none;
            margin-right: 10px;
        }

        .modal-footer .btn-primary {
            background-color: #007bff;
            color: #fff;
            border: none;
        }

        .modal-footer .btn-primary:hover {
            background-color: #0056b3;
        }

        /* --- CSS Responsif Tambahan untuk Tampilan Mobile --- */
        @media (max-width: 767.98px) {
            .container-fluid {
                padding-left: 15px;
                padding-right: 15px;
            }

            /* Ukuran font untuk header dan paragraf utama */
            .cardb-beranda .card-body h4 {
                font-size: 1.2rem;
                /* Sedikit lebih kecil dari desktop */
            }

            .cardb-beranda .card-body p {
                font-size: 0.9rem;
                /* Lebih kecil agar muat */
            }

            /* Penyesuaian card statistik utama */
            .row .col-xl-3,
            .row .col-md-6 {
                flex: 0 0 100%;
                /* Setiap card ambil 100% lebar */
                max-width: 100%;
            }

            /* Penyesuaian card statistik tambahan (superAdmin/admin) */
            .row .col-xl-9,
            .row .col-lg-5,
            .row .col-lg-7 {
                flex: 0 0 100%;
                max-width: 100%;
            }

            /* Atur ulang margin-bottom antar card di mobile */
            .row>div.col-xl-3.mb-4,
            .row>div.col-xl-6.mb-4,
            .row>div.col-md-12.mb-4 {
                margin-bottom: 1rem !important;
                /* Kurangi margin antar card */
            }

            /* Pastikan card Ringkasan Sistem/Pengumuman (col-xl-9 / col-lg-5) juga ambil 100% */
            .col-xl-9.col-md-6.mb-4,
            .col-xl-4.col-lg-5.d-flex.flex-column {
                flex: 0 0 100%;
                max-width: 100%;
            }

            /* Table Responsive for 7 Dokumen Terbaru */
            .table-responsive {
                border: 0;
                /* Hapus border bawaan untuk tampilan mobile yang lebih bersih */
            }

            .table.table-bordered th,
            .table.table-bordered td {
                white-space: nowrap;
                /* Cegah teks pecah baris dalam sel */
                padding: 0.75rem 0.5rem;
                /* Kurangi padding tabel */
                font-size: 0.8rem;
                /* Perkecil font tabel */
            }

            /* Styling untuk thead agar tetap terlihat saat scroll */
            .table thead {
                display: none;
                /* Sembunyikan thead default */
            }

            .table tbody tr {
                display: block;
                /* Buat setiap baris menjadi block */
                margin-bottom: 0.625em;
                /* Spasi antar baris */
                border: 1px solid #dee2e6;
                /* Tambahkan border untuk setiap row */
                border-radius: .25rem;
                padding: 0.5rem;
            }

            .table tbody td {
                display: block;
                /* Setiap sel jadi block */
                text-align: right;
                /* Teks di kanan */
                border: none;
                /* Hapus border sel */
                position: relative;
                padding-left: 50% !important;
                /* Beri ruang untuk label */
                font-size: 0.85rem;
            }

            .table tbody td::before {
                content: attr(data-label);
                /* Gunakan atribut data-label sebagai label */
                position: absolute;
                left: 0.5rem;
                width: 45%;
                padding-right: 10px;
                white-space: nowrap;
                text-align: left;
                font-weight: bold;
                color: #495057;
            }

            /* Sesuaikan lebar kolom Aksi di tabel mobile */
            .table tbody td:last-child {
                text-align: center;
                padding-top: 1rem !important;
                padding-bottom: 0.5rem !important;
            }

            .table tbody td:last-child::before {
                content: '';
                /* Hapus label untuk kolom aksi */
            }


            /* Tips Penggunaan dan Motivasi */
            .alert {
                font-size: 0.9rem;
                padding: 0.75rem 1rem;
            }

            /* Pastikan elemen `flex-fill` bekerja dengan baik */
            .d-flex.flex-column .card.flex-fill {
                height: auto !important;
                /* Override height agar responsif */
            }
        }

        /* Penyesuaian untuk tampilan tablet (min-width 768px dan max-width 991.98px) */
        @media (min-width: 768px) and (max-width: 991.98px) {

            /* Card statistik utama bisa tetap 2 kolom */
            .row .col-md-6 {
                flex: 0 0 50%;
                max-width: 50%;
            }

            /* Dokumen Terbaru dan Ringkasan Sistem/Pemberitahuan */
            .col-xl-8.col-lg-7,
            /* Dokumen Terbaru */
            .col-xl-4.col-lg-5

            /* Kanan */
                {
                flex: 0 0 100%;
                /* Jadikan 100% di tablet agar tidak terlalu sempit */
                max-width: 100%;
            }

            /* Atur ulang margin jika diperlukan */
            .row .col-xl-8.col-lg-7+.col-xl-4.col-lg-5 {
                margin-top: 1.5rem;
                /* Tambahkan margin jika kolom kanan jatuh ke bawah */
            }

            .table th,
            .table td {
                font-size: 0.9rem;
                /* Sedikit perkecil font tabel di tablet */
            }
        }
    </style>
    @php
        $user = Auth::user();
        $nama = '';

        if ($user->role === 'superAdmin') {
            $nama = 'Super Admin';
        } elseif ($user->role === 'admin') {
            $nama = 'Admin';
        } elseif ($user->role === 'pegawai') {
            $nama = $user->name; // Ambil nama asli jika role pegawai
        }
    @endphp

    {{-- Konten Khusus Super Admin / Admin --}}

    {{-- Baris Header & Sambutan --}}
    <div class="row mb-4">
        <div class="col-lg-12">
            <div class="card shadow cardb-beranda">
                <div class="card-header py-3">
                    <h3 class="m-0 font-weight-bold brd">Beranda</h3>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h4>Halo, selamat datang {{ $nama }}!</h4>
                        <p>Selamat datang di platform arsip digital Anda. Aplikasi ini dirancang untuk memudahkan
                            pengelolaan dan akses dokumen-dokumen penting, memastikan informasi Anda tersimpan aman dan
                            selalu siap diakses. Kami berkomitmen untuk mendukung efisiensi alur kerja Anda dalam mengelola
                            berkas kepegawaian.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if (Auth::user()->role == 'pegawai')
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card shadow cardb">
                    <div class="card-header bg-info font-weight-bold text-white">
                        Wajib Dipahami !!!
                    </div>
                    <div class="card-body">
                        <ul>
                            <li>Lengkapi Data Profil dan Ganti Password Agar Bisa Mengakses Menu Berkas untuk Upload
                                dokumen.</li>
                            <li>Pastikan dokumen yang di Upload PDF/Gambar(png, jpg).</li>
                            <li>Ganti password secara berkala untuk keamanan akun.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    @endif
    @if ($user->role === 'superAdmin' || $user->role === 'admin')
        {{-- Baris Statistik Utama (Cards) --}}
        <div class="row">

            {{-- Card: Total Dokumen --}}
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2 cardb">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Total Dokumen</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalDokumen ?? '0' }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-file-alt fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card: Total Pegawai --}}
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2 cardb">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Total Pegawai</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalPegawai ?? '0' }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-users fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card: Total Pegawai yang sudah Melengkapi Berkas --}}
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-info shadow h-100 py-2 cardb">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Pegawai yang sudah
                                    Melengkapi Berkas</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalPegawaiLengkap ?? '0' }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-user-check fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card: Total Pegawai yang Belum Melengkapi Berkas --}}
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-warning shadow h-100 py-2 cardb">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                    Total Pegawai yang Belum Melengkapi Berkas</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalPegawaiBelumLengkap ?? '0' }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-user-times fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Baris Statistik Tambahan (Untuk Super Admin dan Admin) --}}
        <div class="row">
            {{-- Kolom Pertama: Conditional based on role --}}
            @if ($user->role === 'superAdmin')
                {{-- Card: Total Admin (Hanya untuk Super Admin) --}}
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-danger shadow h-100 py-2 cardb">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                        Total Admin</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalAdmin ?? '0' }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-user-shield fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @elseif ($user->role === 'admin')
                {{-- Card: Aksi Cepat Admin (Untuk Admin) --}}
                {{-- <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-info shadow h-100 py-2 cardb">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        Aksi Cepat Admin</div>
                                    <div class="text-gray-800 small">
                                        <p class="mb-1"><i class="fas fa-users mr-1"></i> Kelola data pegawai.</p>
                                        <p class="mb-0"><i class="fas fa-folder-open mr-1"></i> Periksa berkas pegawai.
                                        </p>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-desktop fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}
            @endif
            {{-- Card: Ringkasan Sistem & Pengumuman (Mengisi sisa lebar, untuk Super Admin dan Admin) --}}
            <div class="col-xl-9 col-md-6 mb-4"> {{-- col-xl-9 untuk mengisi sisa 9 kolom di desktop --}}
                <div class="card border-left-primary shadow h-100 py-2 cardb">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Ringkasan Sistem</div>
                                <div class="text-gray-800 small">
                                    <p class="mb-1"><i class="fas fa-users text-success mr-2"></i> Berkas Pegawai :
                                        Melihat Data Profil dan Berkas Pegawai Secara Detail.</p>
                                    <p class="mb-1"><i class="fas fa-folder-open text-warning mr-2"></i> Kelola Berkas :
                                        Melihat Daftar Berkas yang Telah Dikirimkan Oleh Pegawai Secara Keseluruhan.</p>
                                    @if ($user->role === 'superAdmin')
                                        <p class="mb-1"><i class="fas fa-user-cog text-dark mr-2"></i> Kelola Admin :
                                            Melihat Daftar Admin yang Telah Ditambahkan.</p>
                                    @endif
                                    <p class="mb-0"><i class="fas fa-user-plus text-info mr-2"></i> Tambah : Menambah
                                        Users.</p>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-cogs fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        {{-- Baris Dokumen Terbaru dan Status Kelengkapan Berkas Pegawai --}}
        <div class="row align-items-stretch"> {{-- Tambahkan align-items-stretch di sini --}}
            {{-- Bagian 7 Dokumen Terbaru --}}
            <div class="col-xl-8 col-lg-7 d-flex"> {{-- Tambahkan d-flex di sini --}}
                <div class="card shadow mb-4 flex-fill"> {{-- Tambahkan flex-fill di sini --}}
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">7 Dokumen Terbaru</h6>
                    </div>
                    <div class="card-body">
                        @if (isset($dokumenTerbaru) && $dokumenTerbaru->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-bordered" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Keterangan Dokumen</th>
                                            <th>Kategori</th>
                                            <th>Pengunggah</th>
                                            <th>Tanggal Unggah</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($dokumenTerbaru as $dokumen)
                                            <tr>
                                                <td data-label="Keterangan Dokumen">
                                                    {{ $dokumen->keterangan ?? 'Tidak ada keterangan' }}</td>
                                                <td data-label="Kategori">{{ $dokumen->kategori_slug ?? 'N/A' }}</td>
                                                <td data-label="Pengunggah">{{ $dokumen->user->name ?? 'N/A' }}</td>
                                                <td data-label="Tanggal Unggah">
                                                    {{ $dokumen->created_at->format('d M Y H:i') }}</td>
                                                <td data-label="Aksi">
                                                    <a href="{{ route('berkas.show', $dokumen->id) }}"
                                                        class="btn btn-info btn-sm">Detail</a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-center">Belum ada dokumen yang diunggah.</p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan yang berisi dua card (Status Kelengkapan dan Pemberitahuan Penting) --}}
            <div class="col-xl-4 col-lg-5 d-flex flex-column"> {{-- Tambahkan d-flex flex-column di sini --}}
                {{-- Bagian Status Kelengkapan Berkas Pegawai --}}
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Status Kelengkapan Berkas Pegawai</h6>
                    </div>
                    <div class="card-body text-center">
                        @php
                            $persentaseLengkap = 0;
                            if ($totalPegawai > 0) {
                                $persentaseLengkap = round(($totalPegawaiLengkap / $totalPegawai) * 100);
                            }
                        @endphp
                        <div class="h1 mb-2 text-gray-800">{{ $persentaseLengkap }}%</div>
                        <p class="text-muted">Pegawai Telah Melengkapi Berkas</p>
                        <div class="progress progress-sm mb-2">
                            <div class="progress-bar bg-info" role="progressbar"
                                style="width: {{ $persentaseLengkap }}%" aria-valuenow="{{ $persentaseLengkap }}"
                                aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <p class="small text-muted">
                            {{ $totalPegawaiLengkap }} dari {{ $totalPegawai }} pegawai telah melengkapi berkas.
                            <br> ({{ $totalPegawaiBelumLengkap }} pegawai belum lengkap)
                        </p>
                        <a href="{{ route('profil.pegawai') }}" class="btn btn-sm btn-outline-primary mt-3">Lihat Detail
                            Pegawai</a>
                    </div>
                </div>

                <div class="card shadow mb-4 mt-4 flex-fill">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Pemberitahuan Penting</h6>
                    </div>
                    <div class="card-body">
                        <p class="small">
                            <i class="fas fa-bullhorn text-warning mr-2"></i> Mohon pastikan data pegawai selalu
                            diperbarui.
                        </p>
                        <p class="small mb-0">
                            <i class="fas fa-lightbulb text-info mr-2"></i> Gunakan fitur filter untuk pencarian data yang
                            lebih spesifik.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="row">
            {{-- Card: Status Berkas Saya --}}
            <div class="col-xl-6 col-md-6 mb-4 cardb">
                @php
                    $statusBerkas = $user->lengkap_berkas ? 'Lengkap' : 'Belum Lengkap';
                    $borderColor = $user->lengkap_berkas ? 'border-left-success' : 'border-left-danger';
                    $textColor = $user->lengkap_berkas ? 'text-success' : 'text-danger';
                    $icon = $user->lengkap_berkas ? 'fa-check-circle' : 'fa-exclamation-circle';
                    $message = $user->lengkap_berkas
                        ? 'Semua berkas wajib sudah diunggah.'
                        : 'Beberapa berkas wajib belum diunggah.';
                @endphp
                <div class="card {{ $borderColor }} shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold {{ $textColor }} text-uppercase mb-1">
                                    Status Kelengkapan Berkas Saya</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $statusBerkas }}</div>
                                <div class="text-muted small mt-1">{{ $message }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas {{ $icon }} fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card: Pengumuman Terbaru untuk Pegawai (Sudah ada ikonnya) --}}
            <div class="col-xl-6 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2 cardb">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Ringkasan Sistem</div>
                                <div class="text-gray-800 small">
                                    <p class="mb-1"><i class="fas fa-user text-success mr-2"></i> Profil : Melihat dan
                                        Mengedit Data Profil Pribadi Serta Dapat Mengganti Password.</p>
                                    <p class="mb-0"><i class="fas fa-folder-open text-warning mr-2"></i>Berkas :
                                        MengUpload Berkas yang dibutuhkan.</p>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-cogs fa-2x text-gray-300"></i> {{-- Icon untuk Ringkasan Sistem --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card: Berkas Diunggah --}}
            <div class="col-md-3 col-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2 cardb">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center"> {{-- Tambahkan row no-gutters --}}
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Berkas Diunggah
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $count_berkas }} Berkas</div>
                            </div>
                            <div class="col-auto"> {{-- Tambahkan col-auto untuk ikon --}}
                                <i class="fas fa-folder fa-2x text-gray-300"></i> {{-- Icon folder untuk berkas --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card: Status Profil --}}
            <div class="col-md-3 col-6 mb-4">
                <div class="card border-left-danger shadow h-100 py-2 cardb">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center"> {{-- Tambahkan row no-gutters --}}
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Status Profil</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    {{ $isProfilLengkap ? 'Lengkap' : 'Belum Lengkap' }}
                                </div>
                            </div>
                            <div class="col-auto"> {{-- Tambahkan col-auto untuk ikon --}}
                                <i class="fas fa-user-circle fa-2x text-gray-300"></i> {{-- Icon user-circle untuk profil --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card: Waktu Login --}}
            <div class="col-md-3 col-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2 cardb">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center"> {{-- Tambahkan row no-gutters --}}
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Waktu Login</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    {{ \Carbon\Carbon::parse($lastLogin)->format('d M Y, H:i') }}
                                </div>
                            </div>
                            <div class="col-auto"> {{-- Tambahkan col-auto untuk ikon --}}
                                <i class="fas fa-clock fa-2x text-gray-300"></i> {{-- Icon clock untuk waktu login --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card: Terakhir Upload --}}
            <div class="col-md-3 col-6 mb-4">
                <div class="card border-left-warning shadow h-100 py-2 cardb">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center"> {{-- Tambahkan row no-gutters --}}
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Terakhir Upload
                                    Berkas
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $namaBerkas }}</div>
                            </div>
                            <div class="col-auto"> {{-- Tambahkan col-auto untuk ikon --}}
                                <i class="fas fa-upload fa-2x text-gray-300"></i> {{-- Icon upload untuk terakhir upload --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        </div>
        <div class="row mt-4 ">
            <div class="col-md-12 cardb ">
                <div class="alert alert-primary text-center" role="alert">
                    <strong>“Integritas adalah melakukan hal yang benar, bahkan ketika tak ada yang melihat.”</strong>
                </div>
            </div>
        </div>

    @endif

@endsection

{{-- @unless (Request::is('pegawai/profil'))
    @include('components.modal-peringatan')
@endunless --}}


@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var modalElement = document.getElementById('passwordChangeWarningModal');
            if (modalElement) {
                var passwordChangeWarningModal = new bootstrap.Modal(modalElement, {
                    backdrop: 'static',
                    keyboard: false
                });
                passwordChangeWarningModal.show();
            }
        });
    </script>
@endpush

@push('scripts')
    {{-- Fungsi untuk format angka (dari template SB Admin 2) --}}
    <script>
        function number_format(number, decimals, dec_point, thousands_sep) {
            // original function from SB Admin 2 template
            number = (number + '').replace(/[^0-9+\-Ee.]/g, '');
            var n = !isFinite(+number) ? 0 : +number,
                prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
                sep = (typeof thousands_sep === 'undefined') ? ',' : thousands_sep,
                dec = (typeof dec_point === 'undefined') ? '.' : dec_point,
                s = '',
                toFixedFix = function(n, prec) {
                    var k = Math.pow(10, prec);
                    return '' + Math.round(n * k) / k;
                };
            s = (prec ? toFixedFix(n, prec) : '' + Math.round(n)).split('.');
            if (s[0].length > 3) {
                s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
            }
            if ((s[1] || '').length < prec) {
                s[1] = s[1] || '';
                s[1] += new Array(prec - s[1].length + 1).join('0');
            }
            return s.join(dec);
        }

        // Area Chart - Tren Unggahan Dokumen (Scriptnya tetap ada jika diperlukan di masa depan, tapi elemennya sudah dihapus)
        var ctxArea = document.getElementById("myAreaChart");
        if (ctxArea) { // Tambahkan cek ini agar tidak error jika elemen tidak ada
            var myAreaChart = new Chart(ctxArea, {
                type: 'line',
                data: {
                    labels: @json($chartLabels ?? []),
                    datasets: [{
                        label: "Jumlah Dokumen",
                        lineTension: 0.3,
                        backgroundColor: "rgba(78, 115, 223, 0.05)",
                        borderColor: "rgba(78, 115, 223, 1)",
                        pointRadius: 3,
                        pointBackgroundColor: "rgba(78, 115, 223, 1)",
                        pointBorderColor: "rgba(78, 115, 223, 1)",
                        pointHoverRadius: 3,
                        pointHoverBackgroundColor: "rgba(78, 115, 223, 1)",
                        pointHoverBorderColor: "rgba(78, 115, 223, 1)",
                        pointHitRadius: 10,
                        pointBorderWidth: 2,
                        data: @json($chartData ?? []),
                    }],
                },
                options: {
                    maintainAspectRatio: false,
                    layout: {
                        padding: {
                            left: 10,
                            right: 25,
                            top: 25,
                            bottom: 0
                        }
                    },
                    scales: {
                        xAxes: [{
                            time: {
                                unit: 'date'
                            },
                            gridLines: {
                                display: false,
                                drawBorder: false
                            },
                            ticks: {
                                maxTicksLimit: 7
                            }
                        }],
                        yAxes: [{
                            ticks: {
                                min: 0,
                                maxTicksLimit: 5,
                                padding: 10,
                                callback: function(value, index, values) {
                                    return number_format(value);
                                }
                            },
                            gridLines: {
                                color: "rgb(234, 236, 244)",
                                zeroLineColor: "rgb(234, 236, 244)",
                                drawBorder: false,
                                borderDash: [2],
                                zeroLineBorderDash: [2]
                            }
                        }],
                    },
                    legend: {
                        display: false
                    },
                    tooltips: {
                        backgroundColor: "rgb(255,255,255)",
                        bodyFontColor: "#858796",
                        titleMarginBottom: 10,
                        titleFontColor: '#6e707e',
                        titleFontSize: 14,
                        borderColor: '#dddfeb',
                        borderWidth: 1,
                        xPadding: 15,
                        yPadding: 15,
                        displayColors: false,
                        intersect: false,
                        mode: 'index',
                        caretPadding: 10,
                        callbacks: {
                            label: function(tooltipItem, chart) {
                                var datasetLabel = chart.datasets[tooltipItem.datasetIndex].label || '';
                                return datasetLabel + ': ' + number_format(tooltipItem.yLabel);
                            }
                        }
                    }
                }
            });
        }
    </script>
@endpush
