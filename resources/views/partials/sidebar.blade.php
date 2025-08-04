<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Side Bar</title>

</head>

<body>


    <!-- Page Wrapper -->
    <div id="wrapper">


        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center"
                href="{{ route('dashboard.beranda') }}">
                <div class="sidebar-brand-icon">
                    <img src="{{ asset('img/logo.png') }}" alt="Logo" height="45">
                </div>
                <div class="sidebar-brand-text mx-1 d-none d-lg-block" id="logoText">
                    <img src="{{ asset('img/bapenda.png') }}" alt="Bapenda" height="50">
                </div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Nav Item - Beranda -->
            <li class="nav-item {{ request()->routeIs('dashboard.beranda') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('dashboard.beranda') }}">
                    <i class="fas fa-fw fa-home"></i>
                    <span>Beranda</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Adminstrasi
            </div>

            @auth
                @if (Auth::user()->role == 'superAdmin' || Auth::user()->role == 'admin')
                    <!-- Nav Item - Profil Pegawai -->
                    <li class="nav-item {{ request()->routeIs('profil.pegawai') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('profil.pegawai') }}">
                            <i class="fas fa-fw fa-users"></i>
                            <span>Berkas Pegawai</span></a>
                    </li>
                @endif

                @if (Auth::user()->role == 'superAdmin' || Auth::user()->role == 'admin')
                    <!-- Nav Item - Profil Pegawai -->
                    <li class="nav-item {{ request()->routeIs('admin.kelola.berkas') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('admin.kelola.berkas') }}">
                            <i class="fas fa-fw fa-folder-open"></i>
                            <span>Kelola Berkas</span></a>
                    </li>
                @endif

                @if (Auth::user()->role == 'pegawai')
                    <!-- Nav Item - Profil Pegawai untuk Pegawai -->
                    <li class="nav-item {{ request()->routeIs('pegawai.profil') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('pegawai.profil') }}">
                            <i class="fas fa-fw fa-user"></i>
                            <span>Profil</span></a>
                    </li>
                @endif

                @if (Auth::user()->role == 'pegawai')
                    <!-- Nav Item - Profil Pegawai untuk Pegawai -->
                    <li class="nav-item {{ request()->routeIs('pegawai.berkas') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('pegawai.berkas') }}">
                            <i class="fas fa-fw fa-folder-open"></i>
                            <span>Berkas</span></a>
                    </li>
                @endif

                @if (Auth::user()->role == 'superAdmin')
                    <li class="nav-item {{ request()->routeIs('kelola.admin') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('kelola.admin') }}">
                            <i class="fas fa-users-cog"></i>
                            <span>Kelola Admin</span>
                        </a>
                    </li>
                @endif


                <!-- Nav Item - Tambah Role -->
                @if (Auth::user()->role == 'superAdmin' || Auth::user()->role == 'admin')
                    <li class="nav-item">
                        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePagesRole"
                            aria-expanded="true" aria-controls="collapsePagesRole">
                            <i class="fas fa-fw fa-user-plus"></i>
                            <span>Tambah</span>
                        </a>
                        <div id="collapsePagesRole" class="collapse" aria-labelledby="headingPages"
                            data-parent="#accordionSidebar">
                            <div class="bg-white py-2 collapse-inner rounded">
                                <h6 class="collapse-header">Pilih User:</h6>
                                @if (Auth::user()->role == 'superAdmin')
                                    <a class="collapse-item" href="{{ route('tambah.admin') }}">Admin</a>
                                @endif
                                <a class="collapse-item" href="{{ route('tambah.pegawai') }}">Pegawai</a>
                            </div>
                        </div>
                    </li>
                @endif


                </li>
            @endauth


            <!-- Divider -->
            {{-- START - Tambah Menu Ganti Password untuk Super Admin BARU --}}
            @auth
                @if (Auth::user()->role == 'superAdmin')
                    <li class="nav-item {{ request()->routeIs('superadmin.change-password') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('superadmin.change-password') }}">
                            <i class="fas fa-fw fa-key"></i> {{-- Icon kunci untuk password --}}
                            <span>Ganti Password</span></a>
                    </li>
                @endif
            @endauth
            <hr class="sidebar-divider d-none d-md-block">


        </ul>
        <!-- End of Sidebar -->

        <script>
            window.addEventListener('resize', function() {
                const body = document.body;

                // Jika layar >= 768px dan body masih punya class "sidebar-toggled"
                if (window.innerWidth >= 768 && body.classList.contains('sidebar-toggled')) {
                    // Hapus class toggle
                    body.classList.remove('sidebar-toggled');

                    const sidebar = document.querySelector('.sidebar');
                    if (sidebar) {
                        sidebar.classList.remove('toggled');
                    }
                }
            });
        </script>
</body>

</html>
