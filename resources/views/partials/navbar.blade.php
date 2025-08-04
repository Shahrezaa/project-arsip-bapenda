<style>
    /* Custom CSS untuk Dropdown Profil */
    /* Tetap di sini karena ini spesifik untuk styling navbar partial */
    .profile-dropdown-card {
        width: 250px;
        /* Lebar default untuk dropdown (bisa disesuaikan) */
        padding: 15px;
        text-align: center;
        /* Agar isi card rata tengah */
    }

    .profile-dropdown-card img {
        width: 100px;
        /* Ukuran gambar di dropdown */
        height: 100px;
        object-fit: cover;
        border-radius: 50%;
        margin-bottom: 10px;
        border: 2px solid #e0e0e0;
    }

    .profile-dropdown-card h6 {
        margin-bottom: 5px;
        font-weight: bold;
        color: #333;
    }

    .profile-dropdown-card p {
        font-size: 0.9em;
        color: #666;
        margin-bottom: 15px;
    }

    /* Menambahkan margin bawah untuk tombol My Profil agar tidak terlalu rapat dengan Logout */
    .profile-dropdown-card .btn-profile {
        margin-bottom: 5px;
        /* Jarak antara tombol My Profil dan Logout */
    }


    /* Responsive adjustments for the user info in navbar for smaller screens */
    @media (max-width: 767.98px) {
        .navbar-nav .nav-item.no-arrow .nav-link.d-flex.align-items-center {
            padding-left: 0.75rem;
            padding-right: 0.75rem;
        }

        /* Sembunyikan nama di mobile agar tidak terlalu panjang */
        .navbar-nav .nav-item.no-arrow .nav-link.d-flex.align-items-center .mr-2.d-none.d-lg-inline.text-gray-600.small {
            display: none !important;
        }

        /* --- Perbaikan untuk Dropdown Menu di Mobile --- */
        .dropdown-menu.shadow.animated--grow-in {
            /* Pastikan dropdown menu tidak keluar dari layar */
            left: auto !important;
            /* Batalkan posisi 'right' default */
            right: 10px !important;
            /* Atur posisi dari kanan layar */
            transform: translateX(0%) !important;
            /* Pastikan tidak ada transform yang menggeser */
            max-width: calc(100% - 20px);
            /* Lebar maksimum agar ada margin di kiri-kanan */
            width: 200px;
            /* Atur lebar spesifik yang lebih kecil dari desktop */
            min-width: unset;
            /* Hapus min-width default jika ada */
            box-sizing: border-box;
            /* Pastikan padding dan border masuk dalam lebar */
        }

        .profile-dropdown-card {
            width: 100%;
            /* Pastikan card mengisi penuh lebar dropdown */
            padding: 10px;
            /* Kurangi padding */
        }

        .profile-dropdown-card img {
            width: 70px;
            /* Perkecil gambar profil di dropdown mobile */
            height: 70px;
            margin-bottom: 8px;
            /* Sedikit kurangi margin */
        }

        .profile-dropdown-card h6 {
            font-size: 0.85em;
            /* Perkecil ukuran font nama */
            margin-bottom: 3px;
        }

        .profile-dropdown-card p {
            font-size: 0.75em;
            /* Perkecil ukuran font NIP */
            margin-bottom: 8px;
        }

        .profile-dropdown-card .btn {
            font-size: 0.8em;
            /* Perkecil ukuran font tombol */
            padding: 0.4rem 0.6rem;
            /* Sesuaikan padding tombol */
        }
    }

    /* Responsive adjustments for tablets and medium screens */
    @media (min-width: 768px) and (max-width: 991.98px) {

        /* Untuk tablet, mungkin kita ingin nama tetap terlihat tapi dropdown tidak terlalu besar */
        .profile-dropdown-card {
            width: 220px;
            /* Sedikit lebih kecil dari desktop, tapi lebih besar dari mobile */
        }

        .profile-dropdown-card img {
            width: 90px;
            height: 90px;
        }

        .profile-dropdown-card h6 {
            font-size: 1em;
        }

        .profile-dropdown-card p {
            font-size: 0.85em;
        }
    }
</style>

<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 sticky-top shadow">

    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
        <i class="fa fa-bars"></i>
    </button>

    <ul class="navbar-nav ml-auto">

        <div class="topbar-divider d-none d-sm-block"></div>

        @auth
            @php
                $user = Auth::user();
                // Pastikan path default user.png ada di public/img/
                $profilePhotoUrl = $user->foto
                    ? asset('storage/foto_profil/' . $user->foto)
                    : asset('img/default-user.png');
            @endphp

            {{-- Bagian untuk Role Pegawai --}}
            @if ($user->role === 'pegawai')
                <li class="nav-item dropdown no-arrow">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="pegawaiProfileDropdown"
                        role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="mr-2 d-none d-lg-inline text-gray-600 small">{{ $user->name }}</span>
                        <img class="img-profile rounded-circle" src="{{ $profilePhotoUrl }}">
                    </a>
                    <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                        aria-labelledby="pegawaiProfileDropdown">
                        <div class="profile-dropdown-card">
                            <img src="{{ $profilePhotoUrl }}" alt="Foto Profil">
                            <h6>{{ $user->name }}</h6>
                            <p class="text-muted">NIP: {{ $user->nip ?? '-' }}</p>

                            {{-- TOMBOL "MY PROFIL" --}}
                            <a class="btn btn-info btn-block btn-profile" href="{{ route('pegawai.profil') }}">
                                {{-- Sesuaikan 'profil' dengan nama route Anda --}}
                                <i class="fas fa-user fa-sm fa-fw mr-2"></i> My Profil
                            </a>

                            {{-- TOMBOL LOGOUT UNTUK PEGAWAI DI DALAM DROPDOWN --}}
                            {{-- Menggunakan <a> dengan data-toggle dan data-target untuk memicu modal --}}
                            <a class="btn btn-danger btn-block" href="#" data-toggle="modal"
                                data-target="#logoutModal">
                                <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2"></i> Logout
                            </a>
                        </div>
                    </div>
                </li>
            @else
                {{-- Bagian untuk Role Admin/Superadmin --}}
                <li class="nav-item">
                    {{-- Ini adalah tombol button yang Anda berikan dan berfungsi --}}
                    <button class="btn btn-primary" data-toggle="modal" data-target="#logoutModal">
                        Logout
                    </button>
                </li>
            @endif
        @endauth

    </ul>

</nav>
