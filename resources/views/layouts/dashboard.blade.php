<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>@yield('title', 'Dashboard') | Arsip Digital</title>

    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">


    <link href="{{ asset('sbadmin/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <link href="{{ asset('sbadmin/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <style>
        #accordionSidebar.toggled #logoText {
            display: none !important;
        }

        @media (max-width: 768px) {
            #logoText {
                display: none !important;
            }
        }

        /* --- Custom CSS untuk Modal Logout Responsif --- */
        /* Pastikan modal muncul di tengah secara vertikal dan horizontal */
        .modal.fade .modal-dialog {
            /* Override default Bootstrap positioning if needed */
            display: flex;
            /* Aktifkan flexbox */
            align-items: center;
            /* Pusatkan secara vertikal */
            justify-content: center;
            /* Pusatkan secara horizontal */
            min-height: calc(100% - 1rem);
            /* Pastikan dialog memiliki tinggi minimal agar centering bekerja */
            margin: 0.5rem auto;
            /* Margin atas/bawah sedikit, auto untuk tengah horizontal */
        }

        /* Untuk perangkat sangat kecil (phones) */
        @media (max-width: 576px) {
            .modal-dialog {
                margin: 0.5rem;
                /* Kurangi margin agar modal tidak terlalu mepet tepi */
                max-width: calc(100% - 1rem);
                /* Pastikan modal mengisi hampir seluruh lebar */
                width: 100%;
                /* Pastikan lebar 100% dari max-width yang sudah dihitung */
            }

            .modal-content {
                font-size: 0.9em;
                /* Sedikit perkecil ukuran font di dalam modal */
                margin-top: auto;
                /* Pastikan ini tidak mengganggu flex centering */
                margin-bottom: auto;
                /* Pastikan ini tidak mengganggu flex centering */
            }

            .modal-header .modal-title {
                font-size: 1.1em;
                /* Perkecil judul modal */
            }

            .modal-body {
                padding: 1rem;
                /* Sesuaikan padding body modal */
            }

            .modal-footer {
                padding: 0.75rem;
                /* Sesuaikan padding footer modal */
            }

            .modal-footer .btn {
                padding: 0.4rem 0.8rem;
                /* Perkecil padding tombol */
                font-size: 0.8em;
                /* Perkecil font tombol */
            }
        }

        /* Untuk perangkat kecil-menengah (small tablets) */
        @media (min-width: 577px) and (max-width: 768px) {
            .modal-dialog {
                margin: 1.5rem auto;
                /* Margin sedikit lebih besar */
                max-width: 400px;
                /* Batasi lebar modal */
            }

            /* Styling lainnya bisa disesuaikan jika diperlukan,
               tapi biasanya default Bootstrap sudah cukup baik di rentang ini */
        }
    </style>

</head>

<body id="page-top">
    @include('partials.sidebar')

    <div id="content-wrapper" class="d-flex flex-column">

        <div id="content">

            @include('partials.navbar')
            <div class="container-fluid">
                @yield('content')
            </div>
        </div>
    </div>
    </div>
    @include('partials.footer')
    </div>
    </div>
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Apakah Anda yakin untuk Keluar?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Pilih Tombol "Keluar" dibawah untuk mengakhiri sesi Anda saat ini.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-primary">Keluar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="{{ asset('sbadmin/vendor/jquery/jquery.min.js') }}"></script>
        <script src="{{ asset('sbadmin/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

        <script src="{{ asset('sbadmin/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

        <script src="{{ asset('sbadmin/js/sb-admin-2.min.js') }}"></script>

        <script src="{{ asset('sbadmin/vendor/chart.js/Chart.min.js') }}"></script>
    @endpush
    @stack('scripts')
    @yield('scripts')

</body>

</html>
