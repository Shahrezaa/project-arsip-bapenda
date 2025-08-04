@extends('layouts.dashboard')

@section('title', 'Profil Pegawai')

@section('content')
    <style>
        /* CSS Kustom untuk Mengatur Panjang Elemen Filter dan Pencarian */
        .filter-dropdown-width-lengkap {
            width: 160px !important;
            /* Atur lebar sesuai keinginan Anda */
        }

        .filter-dropdown-width-bidang {
            width: 135px !important;
            /* Atur lebar sesuai keinginan Anda */
        }

        .search-input-container #searchInput {
            width: 325px;
            /* Atur lebar input pencarian sesuai keinginan Anda */
        }

        /* Sesuaikan jarak antar elemen jika diperlukan */
        .form-inline .form-control {
            margin-right: 2px;
            /* Jarak default Bootstrap, bisa diatur ulang */
        }

        /* --- CSS Kustom untuk Card Content dan Text Wrapping --- */
        .card-body .d-flex .flex-column-content {
            flex-grow: 1;
            /* Biarkan konten teks mengambil semua ruang yang tersedia */
            flex-shrink: 1;
            /* Izinkan menyusut jika perlu */
            min-width: 0;
            /* Sangat penting untuk memungkinkan teks wrap di flex item */
            overflow-wrap: break-word;
            /* Modern property for word wrapping */
            word-wrap: break-word;
            /* Fallback for older browsers */
            white-space: normal;
            /* Pastikan tidak ada nowrap yang menimpa */
        }

        /* Jika Anda ingin jarak antara gambar dan teks tetap, gunakan gap di flex container */
        .card-body.d-flex {
            gap: 15px;
            /* Sesuaikan jarak ini sesuai kebutuhan */
            align-items: flex-start;
            /* Pastikan item sejajar dari atas */
        }

        /* Sesuaikan ukuran font atau margin saat di-zoom jika diperlukan */
        /* Contoh: */
        /* @media (max-width: 768px) { /* Untuk tablet/mobile atau saat zoom pada desktop */
        /* .card-body .d-flex .flex-column-content h6 {
                                                                                                                                                    font-size: 0.9rem;
                                                                                                                                                }
                                                                                                                                                .card-body .d-flex .flex-column-content p {
                                                                                                                                                    font-size: 0.8rem;
                                                                                                                                                }
                                                                                                                                            } */
    </style>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h3 class="m-0 font-weight-bold text-primary">Data Pegawai</h3>
        </div>
        <div class="card-body">

            <form method="GET" id="filterForm" class="form-inline mb-3 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <label for="status" class="mr-2"><strong>Filter Kelengkapan:</strong></label>
                    <select name="status" id="statusFilter" class="form-control mr-3 filter-dropdown-width-lengkap">
                        <option value="">-- Semua --</option>
                        <option value="lengkap" {{ request('status') == 'lengkap' ? 'selected' : '' }}>Sudah Lengkap
                        </option>
                        <option value="belum" {{ request('status') == 'belum' ? 'selected' : '' }}>Belum Lengkap</option>
                    </select>

                    {{-- Filter Bidang --}}
                    <label for="bidang" class="mr-2"><strong>Filter Bidang:</strong></label>
                    <select name="bidang" id="bidangFilter" class="form-control filter-dropdown-width-bidang">
                        <option value="">-- Semua --</option>
                        {{-- Opsi Bidang yang Spesifik --}}
                        <option value="Sekretariat" {{ request('bidang') == 'Sekretariat' ? 'selected' : '' }}>Sekretariat
                        </option>
                        <option value="Pajak Daerah 1" {{ request('bidang') == 'Pajak Daerah 1' ? 'selected' : '' }}>Pajak
                            Daerah 1</option>
                        <option value="Pajak Daerah 2" {{ request('bidang') == 'Pajak Daerah 2' ? 'selected' : '' }}>Pajak
                            Daerah 2</option>
                        <option value="Pengendalian Pajak Daerah(DALJAK)"
                            {{ request('bidang') == 'Pengendalian Pajak Daerah(DALJAK)' ? 'selected' : '' }}>Pengendalian
                            Pajak Daerah(DALJAK)</option>
                        <option value="P3D" {{ request('bidang') == 'P3D' ? 'selected' : '' }}>P3D</option>
                        <option value="UPT 1" {{ request('bidang') == 'UPT 1' ? 'selected' : '' }}>UPT 1</option>
                        <option value="UPT 2" {{ request('bidang') == 'UPT 2' ? 'selected' : '' }}>UPT 2</option>
                        <option value="UPT 3" {{ request('bidang') == 'UPT 3' ? 'selected' : '' }}>UPT 3</option>
                        <option value="UPT 4" {{ request('bidang') == 'UPT 4' ? 'selected' : '' }}>UPT 4</option>
                        <option value="UPT 5" {{ request('bidang') == 'UPT 5' ? 'selected' : '' }}>UPT 5</option>
                        {{-- @foreach ($bidangs as $bidangOption)
                            @if (!in_array($bidangOption, ['Sekretariat', 'Pajak Daerah 1', 'Pajak Daerah 2', 'Pengendalian Pajak Daerah (Daljak)', 'P3D', 'UPT 1', 'UPT 2', 'UPT 3', 'UPT 4', 'UPT 5']))
                                <option value="{{ $bidangOption }}" {{ request('bidang') == $bidangOption ? 'selected' : '' }}>
                                    {{ $bidangOption }}
                                </option>
                            @endif
                        @endforeach --}}
                    </select>
                </div>

                {{-- Form Pencarian Realtime --}}
                <div class="form-group ml-auto search-input-container">
                    <input type="text" name="search" id="searchInput" class="form-control"
                        placeholder="Cari Nama atau NIP Pegawai..." value="{{ request('search') }}">
                    {{-- Tombol cari dihapus karena pencarian sekarang realtime --}}
                </div>
            </form>

            @if (session('success'))
                <div id="success-alert" class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div id="error-alert" class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div style="max-height: 580px; overflow-y: auto; overflow-x: hidden; width: 100%;">
                <div class="row" id="pegawaiCardsContainer">
                    @foreach ($pegawaiPerBidang as $pegawai)
                        <div class="col-md-3 mb-4 pegawai-card" data-name="{{ strtolower($pegawai->name) }}"
                            data-nip="{{ strtolower($pegawai->nip) }}" data-bidang="{{ $pegawai->bidang ?? '' }}"
                            data-lengkap="{{ $pegawai->lengkap_berkas ? 'lengkap' : 'belum' }}">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body d-flex px-2">
                                    <img src="{{ $pegawai->foto ? asset('storage/foto_profil/' . $pegawai->foto) : asset('img/default-user.png') }}"
                                        class="rounded-circle mr-3" style="width: 90px; height: 90px; object-fit: cover;">

                                    {{-- Tambahkan kelas flex-column-content di sini --}}
                                    <div class="flex-column-content">
                                        <h6 class="mb-1"><strong>{{ $pegawai->name }}</strong></h6>
                                        <p class="mb-1"><strong>NIP:</strong> {{ $pegawai->nip }}</p>
                                        <p class="mb-1"><strong>Bidang:</strong> {{ $pegawai->bidang ?? '-' }}</p>
                                    </div>
                                </div>

                                <div class="card-footer text-right bg-white border-0 pt-0">
                                    <span
                                        class="badge badge-{{ $pegawai->lengkap_berkas ? 'success' : 'danger' }} d-block mb-2">
                                        {{ $pegawai->lengkap_berkas ? 'Lengkap' : 'Belum Lengkap' }}
                                    </span>
                                    <button class="btn btn-sm btn-info" data-toggle="modal"
                                        data-target="#detailModal{{ $pegawai->id }}">Detail</button>

                                    {{-- Tombol Berkas BARU --}}
                                    <a href="{{ route('admin.berkas.pegawai', ['user_id' => $pegawai->id]) }}"
                                        class="btn btn-sm btn-warning">Berkas</a>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="detailModal{{ $pegawai->id }}" tabindex="-1" role="dialog"
                            aria-labelledby="detailModalLabel{{ $pegawai->id }}" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Detail Pegawai</h5>
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    </div>
                                    <div class="modal-body text-left">
                                        <div class="text-center mb-3">
                                            <img src="{{ $pegawai->foto ? asset('storage/foto_profil/' . $pegawai->foto) : asset('img/default-user.png') }}"
                                                class="img-thumbnail rounded-circle" style="width: 200px; height: 200px;">
                                        </div>
                                        <p><strong>Nama:</strong> {{ $pegawai->name }}</p>
                                        <p><strong>NIP:</strong> {{ $pegawai->nip }}</p>
                                        <p><strong>Email:</strong> {{ $pegawai->email ?? '-' }}</p>
                                        <p><strong>No HP:</strong> {{ $pegawai->no_hp ?? '-' }}</p>
                                        <p><strong>Alamat:</strong> {{ $pegawai->alamat ?? '-' }}</p>
                                        <p><strong>Jabatan:</strong> {{ $pegawai->jabatan ?? '-' }}</p>
                                        <p><strong>Bidang:</strong> {{ $pegawai->bidang ?? '-' }}</p>
                                        <div class="mt-2">

                                            <div class="mt-2">
                                                {{-- Tombol Edit Profil --}}
                                                <a href="{{ route('pegawai.edit', $pegawai->id) }}"
                                                    class="btn btn-sm btn-primary mb-1">Edit Profil</a>

                                                {{-- Tombol Reset Password BARU --}}
                                                <form action="{{ route('pegawai.reset-password', $pegawai->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Anda yakin ingin mereset password pegawai ini ke default (123456)?');"
                                                    style="display:inline;">
                                                    @csrf
                                                    @method('PUT') {{-- Gunakan PUT/PATCH untuk update sebagian --}}
                                                    <button type="submit" class="btn btn-sm btn-warning mb-1">Reset
                                                        Password</button>
                                                </form>

                                                {{-- Tombol Hapus --}}
                                                <form action="{{ route('pegawai.hapus', $pegawai->id) }}" method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus pegawai ini?');"
                                                    style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="btn btn-sm btn-danger mb-1">Hapus</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div id="noDataMessage" class="text-center mt-4" style="display: none;">
                    <h4>Data pegawai tidak ditemukan.</h4>
                    <p>Coba sesuaikan filter atau kata kunci pencarian Anda.</p>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Notifikasi Sukses
            const successAlert = document.getElementById('success-alert');
            if (successAlert) {
                setTimeout(function() {
                    successAlert.style.transition = 'opacity 0.5s ease-out';
                    successAlert.style.opacity = '0';
                    setTimeout(function() {
                        successAlert.remove();
                    }, 500);
                }, 2000);
            }

            // Notifikasi Error/Validasi
            const errorAlert = document.getElementById('error-alert');
            if (errorAlert) {
                setTimeout(function() {
                    errorAlert.style.transition = 'opacity 0.5s ease-out';
                    errorAlert.style.opacity = '0';
                    setTimeout(function() {
                        errorAlert.remove();
                    }, 500);
                }, 2000);
            }

            const searchInput = document.getElementById('searchInput');
            const statusFilter = document.getElementById('statusFilter');
            const bidangFilter = document.getElementById('bidangFilter');
            const pegawaiCards = document.querySelectorAll('.pegawai-card');
            const noDataMessage = document.getElementById('noDataMessage'); // Ambil elemen pesan

            function applyFilters() {
                const searchTerm = searchInput.value.toLowerCase();
                const selectedStatus = statusFilter.value;
                const selectedBidang = bidangFilter.value;
                let visibleCardsCount = 0; // Hitung kartu yang terlihat

                pegawaiCards.forEach(card => {
                    const name = card.dataset.name;
                    const nip = card.dataset.nip;
                    const bidang = card.dataset.bidang;
                    const lengkap = card.dataset.lengkap;

                    let isVisible = true;

                    if (searchTerm) {
                        if (!name.includes(searchTerm) && !nip.includes(searchTerm)) {
                            isVisible = false;
                        }
                    }

                    if (selectedStatus && selectedStatus !== lengkap) {
                        isVisible = false;
                    }

                    if (selectedBidang && selectedBidang !== bidang) {
                        isVisible = false;
                    }

                    if (isVisible) {
                        card.style.display = ''; // Tampilkan kartu
                        visibleCardsCount++; // Tambah hitungan jika terlihat
                    } else {
                        card.style.display = 'none'; // Sembunyikan kartu
                    }
                });

                // Tampilkan atau sembunyikan pesan "data tidak ditemukan"
                if (visibleCardsCount === 0) {
                    noDataMessage.style.display = 'block'; // Tampilkan pesan
                } else {
                    noDataMessage.style.display = 'none'; // Sembunyikan pesan
                }
            }

            searchInput.addEventListener('keyup', applyFilters);
            statusFilter.addEventListener('change', applyFilters);
            bidangFilter.addEventListener('change', applyFilters);

            // Panggil applyFilters saat halaman dimuat untuk menerapkan filter yang mungkin sudah ada dari URL
            applyFilters();
        });
    </script>
@endsection
