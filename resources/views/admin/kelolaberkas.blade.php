@extends('layouts.dashboard')

@section('title', 'Kelola Berkas')

@section('content')
    <div class="container-fluid">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h3 class="m-0 font-weight-bold text-primary">Kelola Berkas</h3>
                <div class="d-flex align-items-center"> {{-- Menambahkan div ini untuk membungkus kedua form tombol --}}
                    {{-- FORM REKAP - Diletakkan sebelum downloadAllForm --}}
                    <form action="{{ route('admin.berkas.rekap') }}" method="GET" id="rekapForm" class="ml-2">
                        {{-- Hapus @csrf token untuk method GET --}}
                        <input type="hidden" name="bidang" value="{{ request('bidang') }}" id="rekapBidang">
                        <input type="hidden" name="search" value="{{ request('search') }}" id="rekapSearch">
                        {{-- Perbaiki name dari 'kategori_slug' menjadi 'kategori' agar sesuai dengan request di controller dan ExportRekap --}}
                        <input type="hidden" name="kategori" value="{{ request('kategori') }}" id="rekapKategori">
                        <button type="submit" class="btn btn-warning btn-sm">
                            <i class="fas fa-file-excel"></i> Rekap Kelengkapan Pegawai
                        </button>
                    </form>

                    {{-- FORM DOWNLOAD SEMUA BERKAS --}}
                    <form action="{{ route('admin.berkas.download.all') }}" method="GET" id="downloadAllForm"
                        class="ml-2">
                        {{-- Hapus @csrf token karena ini adalah method GET --}}
                        {{-- @csrf --}}
                        <input type="hidden" name="kategori" id="downloadKategori" value="{{ request('kategori') }}">
                        <input type="hidden" name="bidang" id="downloadBidang" value="{{ request('bidang') }}">
                        <input type="hidden" name="search" id="downloadSearch" value="{{ request('search') }}">
                        <button type="submit" class="btn btn-success btn-sm">
                            <i class="fas fa-download"></i> Download Semua Berkas
                        </button>
                    </form>
                </div> {{-- Akhir div pembungkus --}}
            </div>
            <div class="card-body">
                <form method="GET" id="filterForm"
                    class="form-inline mb-3 d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <label for="kategoriFilter" class="mr-2"><strong>Filter Kategori:</strong></label>
                        <select name="kategori" id="kategoriFilter" class="form-control mr-3 filter-dropdown-width">
                            <option value="">-- Semua --</option>
                            {{-- Opsi Kategori yang Spesifik --}}
                            <option value="sk-pangkat" {{ request('kategori') == 'sk-pangkat' ? 'selected' : '' }}>
                                Sk Pangkat
                            </option>
                            <option value="sk-jabatan" {{ request('kategori') == 'sk-jabatan' ? 'selected' : '' }}>
                                Sk Jabatan</option>
                            <option value="sk-kenaikan-gaji-berkala"
                                {{ request('kategori') == 'sk-kenaikan-gaji-berkala' ? 'selected' : '' }}>
                                SK Kenaikan Gaji Berkala</option>
                            <option value="ktp" {{ request('kategori') == 'ktp' ? 'selected' : '' }}>
                                KTP</option>
                            <option value="ijazah" {{ request('kategori') == 'ijazah' ? 'selected' : '' }}>
                                Ijazah</option>
                            <option value="npwp" {{ request('kategori') == 'npwp' ? 'selected' : '' }}>
                                NPWP</option>
                            <option value="buku-tabungan" {{ request('kategori') == 'buku-tabungan' ? 'selected' : '' }}>
                                Buku Tabungan</option>
                            <option value="lain-lain" {{ request('kategori') == 'lain-lain' ? 'selected' : '' }}>
                                Lain-lain</option>
                            {{-- Jika Anda masih ingin menambahkan kategori dari database, Anda bisa tambahkan ini: --}}
                            {{-- @foreach ($kategoris as $kategoriOption)
                                @if (!in_array($kategoriOption, ['sk-pangkat', 'sk-jabatan', 'sk-kenaikan-gaji-berkala', 'ktp', 'ijazah', 'npwp', 'buku-tabungan', 'lain-lain']))
                                    <option value="{{ $kategoriOption }}" {{ request('kategori') == $kategoriOption ? 'selected' : '' }}>
                                        {{ ucfirst(str_replace('-', ' ', $kategoriOption)) }}
                                    </option>
                                @endif
                            @endforeach --}}
                        </select>

                        <label for="bidang" class="mr-2"><strong>Filter Bidang:</strong></label>
                        <select name="bidang" id="bidangFilter" class="form-control filter-dropdown-width-bidang">
                            <option value="">-- Semua --</option>
                            {{-- Opsi Bidang yang Spesifik --}}
                            <option value="Sekretariat" {{ request('bidang') == 'Sekretariat' ? 'selected' : '' }}>
                                Sekretariat
                            </option>
                            <option value="Pajak Daerah 1" {{ request('bidang') == 'Pajak Daerah 1' ? 'selected' : '' }}>
                                Pajak
                                Daerah 1</option>
                            <option value="Pajak Daerah 2" {{ request('bidang') == 'Pajak Daerah 2' ? 'selected' : '' }}>
                                Pajak
                                Daerah 2</option>
                            <option value="Pengendalian Pajak Daerah(DALJAK)"
                                {{ request('bidang') == 'Pengendalian Pajak Daerah(DALJAK)' ? 'selected' : '' }}>
                                Pengendalian
                                Pajak Daerah(DALJAK)</option>
                            <option value="P3D" {{ request('bidang') == 'P3D' ? 'selected' : '' }}>P3D</option>
                            <option value="UPT 1" {{ request('bidang') == 'UPT 1' ? 'selected' : '' }}>UPT 1</option>
                            <option value="UPT 2" {{ request('bidang') == 'UPT 2' ? 'selected' : '' }}>UPT 2</option>
                            <option value="UPT 3" {{ request('bidang') == 'UPT 3' ? 'selected' : '' }}>UPT 3</option>
                            <option value="UPT 4" {{ request('bidang') == 'UPT 4' ? 'selected' : '' }}>UPT 4</option>
                            <option value="UPT 5" {{ request('bidang') == 'UPT 5' ? 'selected' : '' }}>UPT 5</option>
                            {{-- Jika Anda masih ingin menambahkan bidang dari database, Anda bisa tambahkan ini: --}}
                            {{-- @foreach ($bidangs as $bidangOption)
                                @if (!in_array($bidangOption, ['Sekretariat', 'Pajak Daerah 1', 'Pajak Daerah 2', 'Pengendalian Pajak Daerah (Daljak)', 'P3D', 'UPT 1', 'UPT 2', 'UPT 3', 'UPT 4', 'UPT 5']))
                                    <option value="{{ $bidangOption }}" {{ request('bidang') == $bidangOption ? 'selected' : '' }}>
                                        {{ $bidangOption }}
                                    </option>
                                @endif
                            @endforeach --}}
                        </select>
                    </div>

                    <div class="form-group ml-auto search-input-container">
                        <input type="text" name="search" id="searchInput" class="form-control"
                            placeholder="Cari Nama atau NIP Pegawai..." value="{{ request('search') }}">
                    </div>
                </form>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <div style="max-height: 580px; overflow-y: auto; overflow-x: hidden; width: 100%;">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="berkasTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Pegawai</th>
                                    <th>NIP</th>
                                    <th>Bidang</th>
                                    <th>Kategori Dokumen</th>
                                    <th>File</th>
                                </tr>
                            </thead>
                            <tbody id="berkasTableBody">
                                @php $no = $berkas->firstItem() ?? 1; @endphp
                                @forelse ($berkas as $file)
                                    <tr class="berkas-row" data-nama="{{ strtolower($file->user->name ?? '') }}"
                                        data-nip="{{ strtolower($file->user->nip ?? '') }}"
                                        data-bidang="{{ strtolower($file->user->bidang ?? '') }}"
                                        data-kategori="{{ strtolower($file->kategori_slug ?? '') }}">
                                        <td>{{ $no++ }}</td>
                                        <td>{{ $file->user->name ?? 'N/A' }}</td>
                                        <td>{{ $file->user->nip ?? 'N/A' }}</td>
                                        <td>{{ $file->user->bidang ?? 'N/A' }}</td>
                                        <td>{{ $file->kategori_slug ?? 'N/A' }}</td>
                                        <td>
                                            @if ($file->stored_path)
                                                <div class="file-item">
                                                    @php
                                                        $fileUrl = Storage::url($file->stored_path);
                                                        $extension = pathinfo(
                                                            $file->original_filename ?? $file->stored_path,
                                                            PATHINFO_EXTENSION,
                                                        );
                                                        $isImage = in_array(strtolower($extension), [
                                                            'jpg',
                                                            'jpeg',
                                                            'png',
                                                            'gif',
                                                        ]);
                                                        $isPdf = strtolower($extension) == 'pdf';
                                                    @endphp

                                                    @if ($isImage)
                                                        <a href="{{ $fileUrl }}" data-toggle="modal"
                                                            data-target="#filePreviewModal"
                                                            data-src="{{ $fileUrl }}" data-type="image">
                                                            <img src="{{ $fileUrl }}"
                                                                alt="{{ $file->original_filename ?? 'Image' }}"
                                                                class="img-thumbnail"
                                                                style="width: 50px; height: 50px; object-fit: cover;">
                                                        </a>
                                                    @elseif ($isPdf)
                                                        <a href="{{ $fileUrl }}" data-toggle="modal"
                                                            data-target="#filePreviewModal"
                                                            data-src="{{ $fileUrl }}" data-type="pdf">
                                                            <i class="fas fa-file-pdf fa-2x text-danger"></i>
                                                        </a>
                                                    @else
                                                        <a href="{{ $fileUrl }}" target="_blank" download>
                                                            <i class="fas fa-file fa-2x text-secondary"></i>
                                                        </a>
                                                    @endif
                                                    <span
                                                        class="file-name">{{ $file->original_filename ?? basename($file->stored_path) }}</span>
                                                </div>
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">Tidak ada berkas yang ditemukan.</td>
                                    </tr>
                                @endforelse
                                <tr id="noResultMessage" style="display: none;">
                                    <td colspan="6" class="text-center">Data berkas tidak ditemukan.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="d-flex justify-content-center">
                    {{ $berkas->links() }}
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="filePreviewModal" tabindex="-1" role="dialog" aria-labelledby="filePreviewModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="filePreviewModalLabel">Pratinjau Berkas</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body text-center">
                    <div id="imagePreview" style="display: none;">
                        <img src="" class="img-fluid" alt="Pratinjau Gambar">
                    </div>
                    <div id="pdfPreview" style="display: none;">
                        <iframe src="" width="100%" height="600px" frameborder="0"></iframe>
                    </div>
                    <div id="unsupportedPreview" style="display: none;">
                        <p>Tidak ada pratinjau yang tersedia untuk jenis file ini.</p>
                        <a href="" id="downloadLink" class="btn btn-primary" target="_blank" download>Download
                            File</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const successAlert = document.querySelector('.alert-success');
            if (successAlert) {
                setTimeout(() => {
                    successAlert.remove();
                }, 2000); // Durasi 2 detik (2000 milidetik)
            }
            const errorAlert = document.querySelector('.alert-danger');
            if (errorAlert) {
                setTimeout(() => {
                    errorAlert.remove();
                }, 3000); // Durasi 2 detik (2000 milidetik)
            }

            const kategoriFilter = document.getElementById('kategoriFilter');
            const bidangFilter = document.getElementById('bidangFilter');
            const searchInput = document.getElementById('searchInput');
            const berkasTableBody = document.getElementById('berkasTableBody');
            const allBerkasRows = Array.from(berkasTableBody.querySelectorAll(
                '.berkas-row'));

            // Ambil elemen input hidden untuk form Rekap
            const rekapKategoriInput = document.getElementById('rekapKategori');
            const rekapBidangInput = document.getElementById('rekapBidang');
            const rekapSearchInput = document.getElementById('rekapSearch');

            // Ambil elemen input hidden untuk form Download Semua Berkas
            const downloadKategoriInput = document.getElementById('downloadKategori');
            const downloadBidangInput = document.getElementById('downloadBidang');
            const downloadSearchInput = document.getElementById('downloadSearch');


            function applyTableFilters() {
                const selectedKategori = kategoriFilter.value.toLowerCase();
                const selectedBidang = bidangFilter.value.toLowerCase();
                const searchTerm = searchInput.value.toLowerCase();

                let visibleCount = 0;
                allBerkasRows.forEach(row => {
                    const namaPegawai = row.dataset.nama;
                    const nipPegawai = row.dataset.nip;
                    const bidangPegawai = row.dataset.bidang;
                    const kategoriDokumen = row.dataset.kategori;

                    let isVisible = true;

                    if (selectedKategori && selectedKategori !== kategoriDokumen) {
                        isVisible = false;
                    }

                    if (selectedBidang && selectedBidang !== bidangPegawai) {
                        isVisible = false;
                    }

                    if (searchTerm) {
                        if (!namaPegawai.includes(searchTerm) && !nipPegawai.includes(searchTerm)) {
                            isVisible = false;
                        }
                    }

                    if (isVisible) {
                        row.style.display = '';
                        visibleCount++;
                    } else {
                        row.style.display = 'none';
                    }
                });

                // Tampilkan atau sembunyikan pesan "Data berkas tidak ditemukan"
                const noResultRow = document.getElementById('noResultMessage');
                if (noResultRow) {
                    noResultRow.style.display = visibleCount === 0 ? '' : 'none';
                }

                updateRowNumbers();
                updateDownloadAllFormFilters();
                updateRekapFormFilters(); // Panggil fungsi ini di sini
            }


            function updateRowNumbers() {
                let visibleRows = document.querySelectorAll('.berkas-row[style="display:"]');
                visibleRows.forEach((row, index) => {
                    row.querySelector('td:first-child').innerText = index + 1;
                });
            }

            function updateDownloadAllFormFilters() {
                downloadKategoriInput.value = kategoriFilter.value;
                downloadBidangInput.value = bidangFilter.value;
                downloadSearchInput.value = searchInput.value;
            }

            // FUNGSI BARU UNTUK UPDATE HIDDEN INPUT REKAP FORM
            function updateRekapFormFilters() {
                rekapKategoriInput.value = kategoriFilter.value;
                rekapBidangInput.value = bidangFilter.value;
                rekapSearchInput.value = searchInput.value;
            }


            kategoriFilter.addEventListener('change', applyTableFilters);
            bidangFilter.addEventListener('change', applyTableFilters);
            searchInput.addEventListener('keyup', applyTableFilters);

            applyTableFilters(); // Panggil saat halaman pertama kali dimuat untuk inisialisasi

            $('#filePreviewModal').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget);
                var src = button.data('src');
                var type = button.data('type');

                var modal = $(this);
                modal.find('#imagePreview').hide();
                modal.find('#pdfPreview').hide();
                modal.find('#unsupportedPreview').hide();
                modal.find('#downloadLink').attr('href', '');

                if (type === 'image') {
                    modal.find('#imagePreview img').attr('src', src);
                    modal.find('#imagePreview').show();
                } else if (type === 'pdf') {
                    modal.find('#pdfPreview iframe').attr('src', src);
                    modal.find('#pdfPreview').show();
                } else {
                    modal.find('#downloadLink').attr('href', src);
                    modal.find('#unsupportedPreview').show();
                }
            });
        });
    </script>

    <style>
        .filter-dropdown-width {
            width: 180px;
        }

        .filter-dropdown-width-bidang {
            /* Menambahkan class ini untuk Bidang, jika ingin ukuran berbeda */
            width: 200px;
            /* Contoh lebar untuk Bidang */
        }


        .search-input-container #searchInput {
            width: 250px;
        }

        .form-inline .form-control {
            margin-right: 15px;
        }

        .file-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .file-name {
            word-break: break-all;
        }

        .table td,
        .table th {
            vertical-align: middle;
        }
    </style>
@endsection
