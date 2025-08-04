@extends('layouts.dashboard')

@section('title', 'Detail Berkas Pegawai')

@section('content')

    <style>
        .file-item {
            display: flex;
            align-items: flex-start;
            background-color: #f8f9fc;
            border: 1px solid #e3e6f0;
            border-radius: 0.35rem;
            padding: 10px 15px;
            /* Slightly increased padding for better touch targets */
            margin-bottom: 8px;
            position: relative;
            box-shadow: 0 0.15rem 0.25rem rgba(0, 0, 0, 0.05);
            transition: all 0.2s ease-in-out;
            /* Smooth transition for hover effects */
        }

        .file-item:hover {
            background-color: #e9ecef;
        }

        .file-item .file-icon {
            font-size: 1.6rem;
            /* Slightly larger icon */
            color: #6c757d;
            margin-right: 12px;
            /* Slightly more space */
            flex-shrink: 0;
            align-self: center;
            /* Vertically align icon in center */
        }

        .file-item .file-info {
            display: flex;
            flex-direction: column;
            /* Mengubah ini menjadi kolom agar keterangan di bawah nama */
            align-items: flex-start;
            flex-grow: 1;
            flex-wrap: wrap;
        }

        .file-item .file-name-wrapper {
            display: flex;
            align-items: flex-start;
            width: 100%;
            margin-bottom: 4px;
        }

        .file-item .file-name-display {
            flex-grow: 1;
            white-space: normal;
            word-break: break-word;
            font-size: 0.9rem;
            color: #343a40;
            cursor: pointer;
            text-align: left;
            margin-right: 8px;
            font-weight: 500;
        }

        .file-item .delete-file {
            cursor: pointer;
            color: #dc3545;
            font-size: 1.1rem;
            margin-left: auto;
            padding: 2px;
            flex-shrink: 0;
            align-self: flex-start;
            border-radius: 50%;
            transition: background-color 0.2s ease;
        }

        .file-item .delete-file:hover {
            color: #c82333;
            background-color: rgba(220, 53, 69, 0.1)
        }

        .file-item .file-keterangan-display {
            width: 100%;
            font-size: 0.85rem;
            color: #6c757d;
            text-align: left;
            margin-top: 5px;
            padding-left: 30px;
            /* Indent keterangan agar sejajar dengan nama file di bawah ikon */
            word-break: break-word;
            /* Untuk keterangan yang panjang */
            line-height: 1.4;
        }

        .table-responsive-custom {
            overflow-x: auto;
            max-height: 610px;
            overflow-y: auto;
            margin-bottom: 15px;
            border: 1px solid #e3e6f0;
            border-radius: 0.35rem;
        }

        .table-responsive-custom table {
            min-width: 900px;
            border-collapse: collapse;
            width: 100%;
        }

        .table-responsive-custom thead th {
            position: sticky;
            top: 0;
            background-color: #f8f9fc;
            z-index: 10;
            border-bottom: 1px solid #e3e6f0;
            padding: 12px 15px;
            text-align: center;
        }

        .table-responsive-custom tbody tr td {
            padding: 10px 15px;
            /* Consistent padding */
            vertical-align: top;
            /* Align content to the top */
            border-top: 1px solid #e3e6f0;
        }

        .file-list-container {
            padding: 0;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            align-items: stretch;
            height: 100%;
            box-sizing: border-box;
        }

        .file-list-container .file-item:not(:last-child) {
            border-bottom: 1px solid #e3e6f0;
            padding-bottom: 8px;
            margin-bottom: 8px;
        }

        .file-list-container .text-muted {
            border: none;
            width: 100%;
            text-align: center;
            padding: 0;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
            width: 100%;
        }

        .table.table-bordered tbody tr td.file-list-container {
            border-bottom: 0px !important;
        }

        .file-list-container>.text-muted:only-child {
            border: none;
            background-color: transparent;
        }

        .card-header-flex {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
        }

        .header-left-content {
            display: flex;
            align-items: center;
            flex-shrink: 0;
        }

        .header-right-content {
            flex-grow: 1;
            overflow: hidden;
            position: relative;
            height: 25px;
            display: flex;
            align-items: center;
            margin-left: 15px;
        }

        .marquee-text {
            white-space: nowrap;
            position: absolute;
            animation: marquee 15s linear infinite;
            color: red;
            font-weight: bold;
            font-size: 0.9rem;
        }

        @keyframes marquee {
            0% {
                transform: translateX(165%);
            }

            100% {
                transform: translateX(-100%);
            }
        }

        .submit-button-container {
            position: sticky;
            bottom: 0;
            background-color: #fff;
            padding: 15px 0;
            border-top: 1px solid #e3e6f0;
            text-align: center;
            z-index: 20;
            margin-top: 15px;
        }

        /* Modal Styles */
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

        /* --- Media Queries for Responsiveness --- */

        /* Small devices (phones, 576px and below) */
        @media (max-width: 576px) {
            .card-header-flex {
                flex-direction: column;
                align-items: flex-start;
            }

            .header-left-content {
                margin-bottom: 10px;
            }

            .header-right-content {
                margin-left: 0;
                width: 100%;
                height: 20px;
                /* Adjust height for smaller screens */
            }

            .marquee-text {
                font-size: 0.8rem;
                /* Smaller font for marquee on small screens */
                animation-duration: 10s;
                /* Faster marquee for shorter screens */
            }

            .table-responsive-custom table {
                min-width: 100%;
                /* Allow table to shrink more on very small screens */
            }

            .table-responsive-custom thead th,
            .table-responsive-custom tbody tr td {
                padding: 8px 10px;
                /* Reduced padding for table cells */
                font-size: 0.85rem;
                /* Smaller font size for table content */
            }

            .file-item {
                padding: 8px 10px;
                /* Reduced padding for file items */
                font-size: 0.9rem;
            }

            .file-item .file-icon {
                font-size: 1.4rem;
                margin-right: 8px;
            }

            .file-item .file-name-display {
                font-size: 0.88rem;
            }

            .file-item .delete-file {
                font-size: 1rem;
            }

            .file-item .file-keterangan-display {
                font-size: 0.75rem;
                padding-left: 32px;
                /* Adjusted indent */
            }

            .modal-content {
                padding: 20px;
            }

            .modal-header h5 {
                font-size: 1.15rem;
            }

            .modal-close-button {
                font-size: 1.6rem;
            }

            .modal-body textarea {
                min-height: 80px;
                /* Shorter textarea on small screens */
                font-size: 0.9rem;
            }

            .modal-footer button {
                padding: 8px 15px;
                /* Smaller buttons in modal footer */
                font-size: 0.85rem;
            }
        }

        /* Medium devices (tablets, 768px and below) */
        @media (max-width: 768px) {
            .table-responsive-custom table {
                min-width: 700px;
                /* Adjust minimum width for tablets */
            }

            .card-header-flex {
                flex-direction: column;
                align-items: flex-start;
            }

            .header-left-content {
                margin-bottom: 10px;
            }

            .header-right-content {
                margin-left: 0;
                width: 100%;
            }
        }

        /* Large devices (desktops, 992px and below) */
        @media (max-width: 992px) {
            .table-responsive-custom table {
                min-width: 800px;
                /* Slightly reduce min-width for larger tablets/small laptops */
            }
        }

        .back-button {
            margin-right: 15px;
            font-size: 1.5rem;
            color: #b2bad1;
            text-decoration: none;
        }

        .back-button:hover {
            color: #557cf1;
        }
    </style>

    <link href="{{ asset('sbadmin/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">

    <div class="card shadow mb-4">
        <div class="card-header py-3 card-header-with-back">
            <div class="header-left-content">
                <a href="{{ route('profil.pegawai') }}" class="back-button">
                    <i class="fas fa-arrow-circle-left"></i>
                </a>
                <h4 class="m-0 font-weight-bold text-primary">Cek Berkas {{ $pegawai->name }}</h4>
                <span class="badge badge-{{ $isLengkap ? 'success' : 'danger' }} ml-3" id="berkas-lengkap-status">
                    Status Berkas: {{ $isLengkap ? 'Lengkap' : 'Belum Lengkap' }}
                </span>
            </div>
            {{-- <div class="header-right-content">
                <span class="marquee-text">Note : Pegawai Bisa Upload Lebih Dari 1 File Setiap Kategori Berkas. Ukuran File
                    Max. 2MB!</span>
            </div> --}}
        </div>

        <div class="card-body">
            <div class="table-responsive-custom">
                <table class="table table-bordered text-center" id="berkasTable">
                    <thead>
                        <tr>
                            <th style="width: 2%;">No</th>
                            <th style="width: 25%;">Kategori Berkas</th>
                            <th style="width: 15%;">Upload File</th>
                            <th style="width: 58%;">File</th>
                            {{-- Kolom Keterangan dihapus dari sini --}}
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $kategoriMap = $kategoriMap ?? [
                                'sk-pangkat' => 'SK Pangkat',
                                'sk-jabatan' => 'SK Jabatan',
                                'sk-kenaikan-gaji-berkala' => 'SK Kenaikan Gaji Berkala',
                                'ktp' => 'KTP',
                                'ijazah' => 'Ijazah',
                                'npwp' => 'NPWP',
                                'buku-tabungan' => 'Buku Tabungan',
                                'lain-lain' => 'Lain-lain',
                            ];
                            $index = 0;

                            function getFileIconClass($mimeType)
                            {
                                if (Str::contains($mimeType, 'pdf')) {
                                    return 'fas fa-file-pdf';
                                } elseif (Str::contains($mimeType, 'image')) {
                                    return 'fas fa-file-image';
                                } else {
                                    return 'fas fa-file-alt';
                                }
                            }
                        @endphp

                        @foreach ($kategoriMap as $slug => $namaKategori)
                            <tr data-kategori="{{ $slug }}">
                                <td>{{ ++$index }}</td>
                                <td class="text-left font-weight-bold">{{ $namaKategori }}</td>
                                <td>
                                    <label for="upload-{{ $slug }}" class="btn btn-primary btn-sm">
                                        <i class="fas fa-upload mr-1"></i> Pilih File
                                    </label>
                                    <input type="file" id="upload-{{ $slug }}" class="d-none file-input"
                                        data-kategori-target="{{ $slug }}" accept=".pdf, image/*">
                                </td>
                                <td class="file-list-container" id="file-list-{{ $slug }}">
                                    @if (isset($berkasGrouped[$slug]) && $berkasGrouped[$slug]->isNotEmpty())
                                        @foreach ($berkasGrouped[$slug] as $berkasItem)
                                            <div class="file-item" data-file-id="{{ $berkasItem->id }}"
                                                data-is-temp="false">
                                                <div class="file-info">
                                                    <div class="file-name-wrapper">
                                                        <i
                                                            class="{{ getFileIconClass($berkasItem->mime_type) }} file-icon"></i>
                                                        <span class="file-name-display"
                                                            data-url="{{ Storage::url($berkasItem->stored_path) }}">{{ $berkasItem->original_filename }}</span>
                                                    </div>
                                                    {{-- Keterangan sekarang di dalam file-info di bawah nama file --}}
                                                    <div class="file-keterangan-display"
                                                        data-file-id="{{ $berkasItem->id }}"
                                                        data-keterangan="{{ $berkasItem->keterangan ?? '' }}">
                                                        Keterangan: {{ $berkasItem->keterangan ?? '-' }}
                                                    </div>
                                                </div>
                                                {{-- Hanya tampilkan tombol hapus jika admin/superadmin atau jika pegawai dan berkasnya bisa diedit --}}
                                                @if ($isEditableKeterangan)
                                                    <i class="fas fa-times delete-file"
                                                        data-file-id="{{ $berkasItem->id }}" data-is-temp="false"></i>
                                                @endif
                                            </div>
                                        @endforeach
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                {{-- Kolom keterangan dihapus dari sini --}}
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="submit-button-container">
                <button type="button" id="submitAllChangesBtn" class="btn btn-secondary" disabled>Kirim Perubahan</button>
            </div>
        </div>
    </div>

    <div id="keteranganModal" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Masukkan Keterangan File</h5>
                <button type="button" class="modal-close-button" id="closeKeteranganModal">&times;</button>
            </div>
            <div class="modal-body">
                <p>Kategori: <strong id="modalKategoriName"></strong></p>
                <p>File: <strong id="modalFileName"></strong></p>
                <div class="form-group">
                    <label for="keteranganInput">Keterangan:</label>
                    <textarea class="form-control" id="keteranganInput" rows="4" placeholder="Tulis keterangan di sini..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="cancelKeterangan">Batal</button>
                <button type="button" class="btn btn-primary" id="saveKeteranganModal">Simpan Keterangan</button>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            const MAX_FILE_SIZE = 2 * 1024 * 1024;
            const ALLOWED_MIMES = ['application/pdf', 'image/jpeg', 'image/png', 'image/gif'];
            // Ganti TARGET_USER_ID untuk mengambil dari data pegawai yang sedang dilihat
            const TARGET_USER_ID = {{ $pegawai->id }};
            const USER_NAME = "{{ Str::slug($pegawai->name) }}"; // Menggunakan slug untuk nama user
            const IS_EDITABLE_KETERANGAN = {{ $isEditableKeterangan ? 'true' : 'false' }};

            const KATEGORI_DISPLAY_MAP = @json($kategoriMap);

            let pendingChanges = {
                uploads: [],
                deletions: [],
                keterangan_updates: {},
            };

            let currentFileToUpload = null;
            let currentKategoriSlug = null;

            function getFileIcon(mimeType) {
                if (mimeType.includes('pdf')) {
                    return 'fas fa-file-pdf';
                } else if (mimeType.includes('image')) {
                    return 'fas fa-file-image';
                } else {
                    return 'fas fa-file-alt';
                }
            }

            function updateSubmitButtonState() {
                const hasPendingChanges = pendingChanges.uploads.length > 0 ||
                    pendingChanges.deletions.length > 0 ||
                    Object.keys(pendingChanges.keterangan_updates).length > 0;

                const submitBtn = $('#submitAllChangesBtn');
                submitBtn.prop('disabled', !hasPendingChanges);
                if (hasPendingChanges) {
                    submitBtn.removeClass('btn-secondary').addClass('btn-primary');
                } else {
                    submitBtn.removeClass('btn-primary').addClass('btn-secondary');
                }
            }

            updateSubmitButtonState();

            function showKeteranganModal(file, kategoriSlug) {
                currentFileToUpload = file;
                currentKategoriSlug = kategoriSlug;

                $('#modalKategoriName').text(KATEGORI_DISPLAY_MAP[kategoriSlug] || kategoriSlug);
                $('#modalFileName').text(file.name);
                $('#keteranganInput').val('');
                $('#keteranganModal').addClass('show');
            }

            function hideKeteranganModal() {
                $('#keteranganModal').removeClass('show');
                currentFileToUpload = null;
                currentKategoriSlug = null;
                $('#keteranganInput').val('');
                $(`#upload-${currentKategoriSlug}`).val('');
                updateSubmitButtonState();
            }

            // Fungsi untuk mendapatkan index berikutnya untuk nama file
            function getNextFileIndex(kategoriSlug) {
                const fileItems = $(`#file-list-${kategoriSlug} .file-item[data-is-temp="false"]`).length;
                const tempFileItems = pendingChanges.uploads.filter(item => item.kategori === kategoriSlug).length;
                return fileItems + tempFileItems + 1;
            }

            $('.file-input').on('change', function(e) {
                const kategoriSlug = $(this).data('kategori-target');
                const files = e.target.files;

                if (files.length === 0) {
                    return;
                }

                const file = files[0];

                if (file.size > MAX_FILE_SIZE) {
                    alert(
                        `Ukuran file "${file.name}" (${(file.size / (1024 * 1024)).toFixed(2)} MB) melebihi batas maksimal 2 MB.`
                    );
                    $(this).val('');
                    return;
                }
                if (!ALLOWED_MIMES.includes(file.type)) {
                    alert(
                        `Tipe file "${file.name}" (${file.type}) tidak diizinkan. Hanya PDF atau Gambar (JPG, PNG, GIF) yang diizinkan.`
                    );
                    $(this).val('');
                    return;
                }

                showKeteranganModal(file, kategoriSlug);
            });

            $('#saveKeteranganModal').on('click', function() {
                const keterangan = $('#keteranganInput').val().trim();
                const fileListContainer = $(`#file-list-${currentKategoriSlug}`);

                fileListContainer.find('.text-muted').remove();

                const tempFileId = `temp-${Date.now()}-${Math.random().toString(36).substr(2, 9)}`;
                const tempFilePreviewUrl = URL.createObjectURL(currentFileToUpload);

                const kategoriDisplayName = KATEGORI_DISPLAY_MAP[currentKategoriSlug] ||
                    currentKategoriSlug;
                const fileIndex = getNextFileIndex(currentKategoriSlug);
                // Menyesuaikan nama file yang akan ditampilkan
                const formattedFileName =
                    `${USER_NAME}-${kategoriDisplayName.replace(/\s/g, '-')}-${fileIndex}`;
                const fileExtension = currentFileToUpload.name.split('.').pop(); // Ambil ekstensi asli
                const displayFileName = `${formattedFileName}.${fileExtension} (Menunggu Kirim)`;

                pendingChanges.uploads.push({
                    file: currentFileToUpload,
                    kategori: currentKategoriSlug,
                    keterangan: keterangan,
                    tempId: tempFileId,
                    previewUrl: tempFilePreviewUrl,
                    originalFileName: currentFileToUpload.name, // Simpan nama asli
                    customFileName: `${formattedFileName}.${fileExtension}` // Nama file yang diformat
                });

                const fileItemHtml = `
                    <div class="file-item" data-file-id="${tempFileId}" data-is-temp="true">
                        <div class="file-info">
                            <div class="file-name-wrapper">
                                <i class="${getFileIcon(currentFileToUpload.type)} file-icon"></i>
                                <span class="file-name-display" data-url="${tempFilePreviewUrl}" data-is-temp="true">${displayFileName}</span>
                            </div>
                            <div class="file-keterangan-display" data-file-id="${tempFileId}" data-keterangan="${keterangan}">
                                Keterangan: ${keterangan || '-'} (Menunggu Kirim)
                            </div>
                        </div>
                        <i class="fas fa-times delete-file" data-file-id="${tempFileId}" data-is-temp="true"></i>
                    </div>
                `;
                fileListContainer.append(fileItemHtml);

                hideKeteranganModal();
                updateSubmitButtonState();
            });

            $('#cancelKeterangan, #closeKeteranganModal').on('click', function() {
                // Tidak perlu mencabut URL di sini karena URL hanya dibuat saat "Simpan Keterangan" ditekan
                hideKeteranganModal();
                updateSubmitButtonState();
            });

            $(document).on('click', '.file-item .file-name-display', function() {
                const fileUrl = $(this).data('url');
                if (fileUrl) {
                    window.open(fileUrl, '_blank');
                } else {
                    alert('URL file tidak ditemukan atau file belum diunggah.');
                }
            });

            $(document).on('click', '.file-item .delete-file', function() {
                const fileItem = $(this).closest('.file-item');
                const fileId = fileItem.data('file-id');
                const isTemp = fileItem.data('is-temp');
                const kategoriSlug = fileItem.closest('tr').data('kategori');
                const fileListContainer = $(`#file-list-${kategoriSlug}`);

                if (confirm(
                        'Yakin ingin menghapus file ini? Perubahan akan diterapkan setelah Anda menekan tombol Kirim.'
                    )) {
                    if (isTemp) {
                        pendingChanges.uploads = pendingChanges.uploads.filter(item => {
                            if (item.tempId === fileId) {
                                URL.revokeObjectURL(item.previewUrl);
                                return false;
                            }
                            return true;
                        });
                    } else {
                        if (!pendingChanges.deletions.includes(fileId)) {
                            pendingChanges.deletions.push(fileId);
                        }
                        if (pendingChanges.keterangan_updates.hasOwnProperty(fileId)) {
                            delete pendingChanges.keterangan_updates[fileId];
                        }
                    }

                    fileItem.remove();

                    if (fileListContainer.children('.file-item').length === 0) {
                        fileListContainer.append('<span class="text-muted">-</span>');
                    }
                    updateSubmitButtonState();
                }
            });

            // Handler untuk perubahan keterangan (textarea) - KETERANGAN INI SEKARANG D-NONE TAPI LOGIKANYA TETAP JALAN
            $(document).on('input', '.berkas-keterangan-textarea', function() {
                const fileId = $(this).data('id');
                const isTemp = $(this).data('is-temp');
                const newKeterangan = $(this).val();

                if (isTemp) {
                    const uploadItem = pendingChanges.uploads.find(item => item.tempId === fileId);
                    if (uploadItem) {
                        uploadItem.keterangan = newKeterangan;
                        $(`.file-keterangan-display[data-file-id="${fileId}"]`).text(
                            `Keterangan: ${newKeterangan || '-'} (Menunggu Kirim)`);
                    }
                } else {
                    pendingChanges.keterangan_updates[fileId] = newKeterangan;
                    $(`.file-keterangan-display[data-file-id="${fileId}"]`).text(
                        `Keterangan: ${newKeterangan || '-'} (Perubahan tertunda)`);
                }
                updateSubmitButtonState();
            });


            $('#submitAllChangesBtn').on('click', function() {
                const $btn = $(this);
                $btn.prop('disabled', true).text('Mengirim...');

                const formData = new FormData();
                formData.append('target_user_id', TARGET_USER_ID);
                formData.append('_token', '{{ csrf_token() }}');

                pendingChanges.uploads.forEach((item, index) => {
                    formData.append(`uploads[${index}][file]`, item.file);
                    formData.append(`uploads[${index}][kategori]`, item.kategori);
                    formData.append(`uploads[${index}][keterangan]`, item.keterangan);
                    formData.append(`uploads[${index}][custom_filename]`, item
                        .customFileName); // Kirim nama file kustom
                    URL.revokeObjectURL(item
                        .previewUrl); // Cabut URL setelah ditambahkan ke FormData
                });

                pendingChanges.deletions.forEach((fileId, index) => {
                    formData.append(`deletions[${index}]`, fileId);
                });

                for (const fileId in pendingChanges.keterangan_updates) {
                    formData.append(`keterangan_updates[${fileId}]`, pendingChanges.keterangan_updates[
                        fileId]);
                }

                $.ajax({
                    url: '{{ route('berkas.submitAllChanges') }}',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        alert(response.message || 'Perubahan berhasil disimpan!');

                        const statusBadge = $('#berkas-lengkap-status');
                        statusBadge.text(
                            `Status Berkas: ${response.is_lengkap ? 'Lengkap' : 'Belum Lengkap'}`
                        );
                        statusBadge.removeClass('badge-success badge-danger').addClass(response
                            .is_lengkap ? 'badge-success' : 'badge-danger');

                        updateBerkasView(response.updated_berkas);

                        pendingChanges.uploads = [];
                        pendingChanges.deletions = [];
                        pendingChanges.keterangan_updates = {};

                        updateSubmitButtonState();
                        $btn.text('Kirim Perubahan');
                    },
                    error: function(xhr) {
                        let errorMessage = 'Terjadi kesalahan saat menyimpan perubahan.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                            errorMessage = Object.values(xhr.responseJSON.errors).flat().join(
                                '<br>');
                        }
                        alert(errorMessage);
                        console.error('Submit error:', xhr.responseText);
                        $btn.prop('disabled', false).text('Kirim Perubahan');
                    }
                });
            });

            function updateBerkasView(newBerkasData) {
                $.each(KATEGORI_DISPLAY_MAP, function(slug, name) {
                    const fileListContainer = $(`#file-list-${slug}`);
                    fileListContainer.empty();

                    const berkasItemsForSlug = newBerkasData[slug] || [];

                    if (berkasItemsForSlug.length > 0) {
                        berkasItemsForSlug.forEach(berkas => {
                            const fileItemHtml = `
                                <div class="file-item" data-file-id="${berkas.id}" data-is-temp="false">
                                    <div class="file-info">
                                        <div class="file-name-wrapper">
                                            <i class="${getFileIcon(berkas.mime_type)} file-icon"></i>
                                            <span class="file-name-display" data-url="${berkas.stored_path}">${berkas.original_filename}</span>
                                        </div>
                                        <div class="file-keterangan-display" data-file-id="${berkas.id}" data-keterangan="${berkas.keterangan || ''}">
                                            Keterangan: ${berkas.keterangan || '-'}
                                        </div>
                                    </div>
                                    <i class="fas fa-times delete-file" data-file-id="${berkas.id}" data-is-temp="false"></i>
                                </div>
                            `;
                            fileListContainer.append(fileItemHtml);
                        });
                    } else {
                        fileListContainer.append('<span class="text-muted">-</span>');
                    }
                });
            }
        });
    </script>
@endpush
