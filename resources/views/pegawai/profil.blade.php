@extends('layouts.dashboard')

@section('title', 'Profil Saya')

@section('content')
    <style>
        /*
                                 * CSS Kustom untuk Responsifitas Halaman Profil
                                 * Ditambahkan untuk memastikan tampilan optimal di perangkat mobile, tablet, dan desktop.
                                 */

        /* Penyesuaian umum untuk semua ukuran layar */
        .card.mx-auto {
            max-width: 500px;
            /* Batasi lebar maksimal card untuk tampilan desktop/tablet */
            margin-left: auto;
            margin-right: auto;
        }

        /* Penyesuaian untuk layar sangat kecil (di bawah 576px, 'xs' dalam Bootstrap) */
        @media (max-width: 575.98px) {
            .card.mx-auto {
                max-width: 100%;
                /* Card akan selebar mungkin di layar sangat kecil */
                margin-left: 0;
                margin-right: 0;
                border-radius: 0;
                /* Opsional: hilangkan border-radius agar terlihat full-width */
            }

            .container.mt-4 {
                padding-left: 10px;
                /* Kurangi padding container */
                padding-right: 10px;
                /* Kurangi padding container */
            }

            .form-group label {
                font-size: 0.875rem;
                /* Sedikit perkecil ukuran label */
            }

            .form-control {
                font-size: 0.875rem;
                /* Sedikit perkecil ukuran font input */
                padding: 0.4rem 0.7rem;
                /* Sesuaikan padding */
            }

            .btn {
                padding: 0.5rem 0.8rem;
                /* Sesuaikan padding tombol */
                font-size: 0.9rem;
                /* Perkecil ukuran font tombol */
            }

            #displayMode p {
                font-size: 0.9rem;
                /* Perkecil ukuran font untuk informasi display */
                margin-bottom: 0.4rem;
                /* Kurangi jarak antar paragraf */
            }

            #camera-icon {
                bottom: 3px;
                /* Sesuaikan posisi vertikal ikon kamera */
                padding: 5px;
                /* Sedikit perkecil padding ikon */
                font-size: 0.8rem;
                /* Perkecil ukuran ikon kamera */
            }

            #foto-ukuran-pesan {
                font-size: 0.8rem;
                /* Perkecil ukuran font pesan foto */
            }
        }

        /* Penyesuaian untuk layar mobile (portrait) dan tablet kecil (576px - 767.98px) */
        @media (min-width: 576px) and (max-width: 767.98px) {
            .card.mx-auto {
                max-width: 90%;
                /* Beri sedikit margin di sisi */
                margin-left: auto;
                margin-right: auto;
            }

            .container.mt-4 {
                padding-left: 15px;
                padding-right: 15px;
            }

            .form-group label {
                font-size: 0.9rem;
            }

            .form-control {
                font-size: 0.9rem;
                padding: 0.5rem 0.75rem;
            }

            .btn {
                padding: 0.6rem 1rem;
                font-size: 0.9rem;
            }

            #displayMode p {
                font-size: 0.925rem;
                margin-bottom: 0.5rem;
            }

            #camera-icon {
                bottom: 5px;
                padding: 6px;
                font-size: 0.9rem;
            }
        }

        /* Penyesuaian untuk tablet (landscape) dan layar menengah (768px - 991.98px) */
        @media (min-width: 768px) and (max-width: 991.98px) {
            .card.mx-auto {
                max-width: 600px;
                /* Batasi agar tidak terlalu lebar di tablet */
            }

            .form-group label {
                font-size: 0.95rem;
            }

            .form-control {
                font-size: 0.95rem;
            }

            .btn {
                font-size: 0.95rem;
            }
        }

        /* Penyesuaian untuk desktop dan layar besar (992px ke atas) */
        @media (min-width: 992px) {
            .card.mx-auto {
                max-width: 600px;
                /* Batasi lebar maksimal card di desktop */
            }

            /* Tidak banyak perubahan karena desain sudah cukup baik untuk desktop */
        }

        /*
                                 * Perbaikan kecil pada posisi ikon kamera agar lebih responsif
                                 */
        #camera-icon {
            bottom: 5px;
            /* Sesuaikan posisi vertikal */
            left: 50%;
            transform: translateX(-50%);
            padding: 8px;
            /* Padding default */
            font-size: 1rem;
            /* Ukuran ikon default */
            background: rgba(0, 0, 0, 0.5);
            border-radius: 50%;
            cursor: pointer;
            display: none;
            z-index: 10;
            transition: all 0.2s ease-in-out;
            /* Tambahkan transisi */
        }

        #camera-icon:hover {
            background: rgba(0, 0, 0, 0.7);
            /* Efek hover */
        }
    </style>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h3 class="m-0 font-weight-bold text-primary">Profil</h3>
        </div>
        <div class="card-body">
            <div class="container mt-4">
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

                {{-- FORM UTAMA UNTUK PROFIL (Membungkus Display & Edit Mode) --}}
                <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data" id="profileForm">
                    @csrf
                    {{-- Input HIDDEN untuk FOTO (akan diisi oleh JavaScript dengan Data URL) --}}
                    <input type="hidden" name="foto_hidden" id="foto-hidden-input">

                    <div class="card mx-auto"> {{-- Menggunakan kelas responsif dari CSS kustom di atas --}}
                        <div class="card-body text-left">

                            {{-- AREA FOTO PROFIL (SELALU TERLIHAT, IKON CAMERA HANYA DI MODE EDIT) --}}
                            <div class="position-relative text-center" style="width: 150px; height: 150px; margin: auto;">
                                <img id="foto-preview-display"
                                    src="{{ $user->foto ? asset('storage/foto_profil/' . $user->foto) : asset('img/default-user.png') }}"
                                    class="rounded-circle img-fluid"
                                    style="width: 150px; height: 150px; object-fit: cover;">

                                {{-- Icon kamera (hanya muncul saat mode edit) --}}
                                <label for="upload-foto-input" id="camera-icon" class="position-absolute">
                                    <i class="fa fa-camera text-white"></i>
                                </label>
                                {{-- Input file asli (selalu hidden, dipicu oleh label/ikon kamera) --}}
                                <input type="file" id="upload-foto-input" style="display: none;" accept="image/*"
                                    onchange="previewFoto(this)">
                            </div>

                            <div id="foto-ukuran-pesan" class="text-center mt-2" style="display: none;">
                                <p class="text-muted small">Untuk Foto Profil Gunakan Ukuran 1:1</p>
                            </div>

                            {{-- INFORMASI PROFIL (DISPLAY MODE) --}}
                            <div id="displayMode">
                                <p class="card-title mt-3">Nama: {{ $user->name }}</p>
                                <p class="card-text">NIP: {{ $user->nip ?? '-' }}</p>
                                <p class="card-text">Email: <span id="display-email">{{ $user->email ?? '-' }}</span></p>
                                <p class="card-text">No HP: <span id="display-no_hp">{{ $user->no_hp ?? '-' }}</span></p>
                                <p class="card-text">Jabatan: <span id="display-jabatan">{{ $user->jabatan ?? '-' }}</span>
                                </p>
                                <p class="card-text">Alamat: <span id="display-alamat">{{ $user->alamat ?? '-' }}</span>
                                </p>
                                <p class="card-text">Bidang: <span id="display-bidang">{{ $user->bidang ?? '-' }}</span>
                                </p>

                                <button type="button" onclick="toggleEditMode()" class="btn btn-primary mt-3 btn-block"
                                    id="editButton">Lengkapi Profil</button>
                                <button type="button" class="btn btn-warning mt-2 btn-block" data-toggle="collapse"
                                    data-target="#formPassword">
                                    Ganti Password
                                </button>
                            </div>

                            {{-- FORM INPUT PROFIL (EDIT MODE) --}}
                            <div id="editMode" class="d-none">
                                <div class="form-group mt-3 text-left">
                                    <label for="name">Nama</label>
                                    <input type="text" name="name" id="name" class="form-control"
                                        value="{{ old('name', $user->name) }}" required>
                                </div>

                                <div class="form-group text-left">
                                    <label for="nip">NIP</label>
                                    <input type="text" name="nip" id="nip" class="form-control"
                                        value="{{ old('nip', $user->nip) }}" required maxlength="18">
                                </div>
                                <div class="form-group text-left">
                                    <label>Email</label>
                                    <input type="email" name="email" class="form-control"
                                        value="{{ old('email', $user->email) }}" required>
                                </div>
                                <div class="form-group text-left">
                                    <label>No HP</label>
                                    <input type="text" name="no_hp" class="form-control"
                                        value="{{ old('no_hp', $user->no_hp) }}" required maxlength="13">
                                </div>
                                <div class="form-group text-left">
                                    <label>Jabatan</label>
                                    <input type="text" name="jabatan" class="form-control"
                                        value="{{ old('jabatan', $user->jabatan) }}" required>
                                </div>
                                <div class="form-group text-left">
                                    <label>Alamat</label>
                                    <textarea name="alamat" class="form-control">{{ old('alamat', $user->alamat) }}</textarea>
                                </div>

                                <div class="form-group">
                                    <label>Bidang</label>
                                    <select name="bidang" class="form-control" required>
                                        <option value="">-- Pilih Bidang --</option>
                                        <option value="Sekretariat"
                                            {{ old('bidang', $user->bidang) == 'Sekretariat' ? 'selected' : '' }}>
                                            Sekretariat</option>
                                        <option value="Pajak Daerah 1"
                                            {{ old('bidang', $user->bidang) == 'Pajak Daerah 1' ? 'selected' : '' }}>
                                            Pajak
                                            Daerah 1</option>
                                        <option value="Pajak Daerah 2"
                                            {{ old('bidang', $user->bidang) == 'Pajak Daerah 2' ? 'selected' : '' }}>
                                            Pajak
                                            Daerah 2</option>
                                        <option value="Pengendalian Pajak Daerah(DALJAK)"
                                            {{ old('bidang', $user->bidang) == 'Pengendalian Pajak Daerah(DALJAK)' ? 'selected' : '' }}>
                                            Pengendalian Pajak Daerah(DALJAK)</option>
                                        <option value="P3D"
                                            {{ old('bidang', $user->bidang) == 'P3D' ? 'selected' : '' }}>
                                            P3D</option>
                                        <option value="UPT 1"
                                            {{ old('bidang', $user->bidang) == 'UPT 1' ? 'selected' : '' }}>
                                            UPT 1</option>
                                        <option value="UPT 2"
                                            {{ old('bidang', $user->bidang) == 'UPT 2' ? 'selected' : '' }}>
                                            UPT 2</option>
                                        <option value="UPT 3"
                                            {{ old('bidang', $user->bidang) == 'UPT 3' ? 'selected' : '' }}>
                                            UPT 3</option>
                                        <option value="UPT 4"
                                            {{ old('bidang', $user->bidang) == 'UPT 4' ? 'selected' : '' }}>
                                            UPT 4</option>
                                        <option value="UPT 5"
                                            {{ old('bidang', $user->bidang) == 'UPT 5' ? 'selected' : '' }}>
                                            UPT 5</option>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-success btn-block mt-3">Simpan Perubahan</button>
                                <button type="button" onclick="toggleEditMode(true)"
                                    class="btn btn-secondary btn-block mt-2">Batal</button>
                            </div>
                        </div> {{-- End card-body --}}
                    </div> {{-- End card --}}
                </form> {{-- End profileForm --}}

                {{-- FORM GANTI PASSWORD --}}
                <div id="formPassword" class="collapse mt-4">
                    {{-- Pastikan action mengarah ke rute yang baru --}}
                    <form method="POST" action="{{ route('profil.change.password') }}">
                        @csrf
                        <div class="card mx-auto">
                            <div class="card-header bg-warning text-white">
                                <h5 class="mb-0">Ganti Password</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="password_baru">Password Baru</label>
                                    <input type="password" name="password_baru" id="password_baru" class="form-control"
                                        required minlength="8" maxlength="18">
                                    @error('password_baru')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group mt-3">
                                    <label for="password_baru_confirmation">Konfirmasi Password Baru</label>
                                    <input type="password" name="password_baru_confirmation"
                                        id="password_baru_confirmation" class="form-control" required minlength="8"
                                        maxlength="18">
                                    @error('password_baru_confirmation')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <button type="submit" class="btn btn-primary btn-block mt-4">Ganti Password</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Inisialisasi awal saat halaman dimuat
            document.getElementById('displayMode').classList.remove('d-none'); // Tampilkan mode display
            document.getElementById('editMode').classList.add('d-none'); // Sembunyikan mode edit
            document.getElementById('camera-icon').style.display = 'none'; // Sembunyikan ikon kamera
            document.getElementById('foto-ukuran-pesan').style.display = 'none';

            // Fungsi untuk mengontrol mode tampilan/edit
            // Parameter `reset` digunakan saat tombol batal ditekan
            window.toggleEditMode = function(reset = false) {
                const displayMode = document.getElementById('displayMode');
                const editMode = document.getElementById('editMode');
                const cameraIcon = document.getElementById('camera-icon');
                const fotoPreview = document.getElementById('foto-preview-display');
                const uploadFotoInput = document.getElementById('upload-foto-input');
                const fotoHiddenInput = document.getElementById('foto-hidden-input');
                const fotoUkuranPesan = document.getElementById('foto-ukuran-pesan');

                const editBidangSelect = document.querySelector('#editMode select[name="bidang"]');
                const displayBidangSpan = document.getElementById('display-bidang');

                if (displayMode.classList.contains(
                        'd-none')) { // Jika displayMode sedang tersembunyi (berarti di editMode)
                    // Kembali ke mode display
                    displayMode.classList.remove('d-none');
                    editMode.classList.add('d-none');
                    cameraIcon.style.display = 'none'; // Sembunyikan ikon kamera
                    fotoUkuranPesan.style.display = 'none'; // Sembunyikan pesan ukuran foto

                    if (reset) { // Jika dipicu oleh tombol batal
                        // Kembalikan foto ke awal (dari database)
                        fotoPreview.src =
                            "{{ $user->foto ? asset('storage/foto_profil/' . $user->foto) : asset('img/default-user.png') }}";
                        uploadFotoInput.value = ''; // Kosongkan input file
                        fotoHiddenInput.value = ''; // Kosongkan input hidden juga

                        // Reset nilai form ke nilai awal user, bukan dari old()
                        document.getElementById('name').value = "{{ $user->name ?? '' }}";
                        document.getElementById('nip').value = "{{ $user->nip ?? '' }}";
                        document.querySelector('#editMode input[name="email"]').value =
                            "{{ $user->email ?? '' }}";
                        document.querySelector('#editMode input[name="no_hp"]').value =
                            "{{ $user->no_hp ?? '' }}";
                        document.querySelector('#editMode input[name="jabatan"]').value =
                            "{{ $user->jabatan ?? '' }}";
                        document.querySelector('#editMode textarea[name="alamat"]').value =
                            "{{ $user->alamat ?? '' }}";
                        editBidangSelect.value = "{{ $user->bidang ?? '' }}";

                        // Pastikan tampilan display mode juga direset sesuai data awal
                        document.getElementById('display-email').textContent = "{{ $user->email ?? '-' }}";
                        document.getElementById('display-no_hp').textContent = "{{ $user->no_hp ?? '-' }}";
                        document.getElementById('display-jabatan').textContent = "{{ $user->jabatan ?? '-' }}";
                        document.getElementById('display-alamat').textContent = "{{ $user->alamat ?? '-' }}";
                        displayBidangSpan.textContent = "{{ $user->bidang ?? '-' }}";

                    } else {
                        // Update display mode content with current form values before hiding (if not reset)
                        document.getElementById('display-email').textContent = document.querySelector(
                            '#editMode input[name="email"]').value === '' ? '-' : document.querySelector(
                            '#editMode input[name="email"]').value;
                        document.getElementById('display-no_hp').textContent = document.querySelector(
                            '#editMode input[name="no_hp"]').value === '' ? '-' : document.querySelector(
                            '#editMode input[name="no_hp"]').value;
                        document.getElementById('display-jabatan').textContent = document.querySelector(
                            '#editMode input[name="jabatan"]').value === '' ? '-' : document.querySelector(
                            '#editMode input[name="jabatan"]').value;
                        document.getElementById('display-alamat').textContent = document.querySelector(
                                '#editMode textarea[name="alamat"]').value === '' ? '-' : document
                            .querySelector('#editMode textarea[name="alamat"]').value;
                        displayBidangSpan.textContent = editBidangSelect.value === '' ? '-' : editBidangSelect
                            .value;
                    }

                } else { // Jika displayMode sedang aktif (berarti di displayMode)
                    // Masuk ke mode edit
                    displayMode.classList.add('d-none');
                    editMode.classList.remove('d-none');
                    cameraIcon.style.display = 'block'; // Tampilkan ikon kamera
                    fotoUkuranPesan.style.display = 'block'; // Tampilkan pesan ukuran foto

                    // Sinkronkan nilai form dengan tampilan saat ini
                    document.getElementById('name').value = document.getElementById('displayMode')
                        .querySelector('p:nth-of-type(1)').textContent.replace('Nama: ', '');
                    document.getElementById('nip').value = document.getElementById('displayMode').querySelector(
                        'p:nth-of-type(2)').textContent.replace('NIP: ', '');
                    document.querySelector('#editMode input[name="email"]').value = document.getElementById(
                            'display-email').textContent === '-' ? '' : document.getElementById('display-email')
                        .textContent;
                    document.querySelector('#editMode input[name="no_hp"]').value = document.getElementById(
                            'display-no_hp').textContent === '-' ? '' : document.getElementById('display-no_hp')
                        .textContent;
                    document.querySelector('#editMode input[name="jabatan"]').value = document.getElementById(
                        'display-jabatan').textContent === '-' ? '' : document.getElementById(
                        'display-jabatan').textContent;
                    document.querySelector('#editMode textarea[name="alamat"]').value = document.getElementById(
                        'display-alamat').textContent === '-' ? '' : document.getElementById(
                        'display-alamat').textContent;
                    editBidangSelect.value = displayBidangSpan.textContent === '-' ? '' : displayBidangSpan
                        .textContent;
                }
            };

            // Fungsi untuk pratinjau foto
            window.previewFoto = function(input) {
                if (input.files && input.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        document.getElementById('foto-preview-display').src = e.target.result;
                        document.getElementById('foto-hidden-input').value = e.target
                            .result; // Simpan Data URL ke input hidden
                    }
                    reader.readAsDataURL(input.files[0]);
                }
            };

            // Pastikan mode edit terbuka jika ada error validasi setelah submit
            @if ($errors->any())
                const passwordErrors = document.querySelectorAll('#formPassword .text-danger');
                if (passwordErrors.length > 0) {
                    $('#formPassword').collapse('show');
                } else {
                    toggleEditMode();
                }
            @endif

            // Jika ada success message, pastikan kembali ke mode display dan sembunyikan form password
            @if (session('success'))
                document.getElementById('editMode').classList.add('d-none');
                document.getElementById('displayMode').classList.remove('d-none');
                document.getElementById('camera-icon').style.display = 'none';
                document.getElementById('foto-ukuran-pesan').style.display = 'none';
                $('#formPassword').collapse('hide');
            @endif


            // Notifikasi Sukses
            const successAlert = document.getElementById('success-alert');
            if (successAlert) {
                setTimeout(function() {
                    successAlert.style.transition = 'opacity 0.5s ease-out';
                    successAlert.style.opacity = '0';
                    setTimeout(function() {
                        successAlert.remove(); // Hapus elemen dari DOM setelah transisi
                    }, 500); // Tunggu sampai transisi opacity selesai (0.5 detik)
                }, 2000); // Timeout 2 detik (2000 milidetik)
            }

            // Notifikasi Error/Validasi
            const errorAlert = document.getElementById('error-alert');
            if (errorAlert) {
                setTimeout(function() {
                    errorAlert.style.transition = 'opacity 0.5s ease-out';
                    errorAlert.style.opacity = '0';
                    setTimeout(function() {
                        errorAlert.remove(); // Hapus elemen dari DOM setelah transisi
                    }, 500); // Tunggu sampai transisi opacity selesai (0.5 detik)
                }, 2000); // Timeout 2 detik (2000 milidetik)
            }
        });
    </script>
@endsection
