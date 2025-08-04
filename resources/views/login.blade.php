<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-gH2yIJqKdNHPEq0n4Mqa/HGKIhSkIHeL5AyhkYV8i59U5AR6csBvApHHNl/vI1Bx" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        /* CSS Kustom untuk Responsif */
        body {
            background-image: url('{{ asset('img/background1.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        .login-box {
            max-width: 500px;
            width: 100%;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        .logo-login {
            position: relative;
        }

        .logo-login img {
            max-height: 180px;
            width: auto;
            display: block;
            margin: 0 auto 20px auto;
            transition: transform 0.3s ease-in-out;
        }

        .logo-login img:hover {
            transform: scale(1.05);
        }

        .text-login p {
            font-size: 1rem;
            margin-bottom: 25px;
            line-height: 1.5;
        }

        /* Styling untuk ikon informasi */
        /* Mengganti gaya ikon Anda dengan yang sudah ada di HTML yang Anda berikan */
        .info-icon-container {
            /* Kontainer untuk ikon */
            position: absolute;
            top: 15px;
            left: 15px;
            z-index: 10;
        }

        /* Modal Info Login - Bootstrap sudah menangani centering dan overlay */
        .modal-content {
            border-radius: 8px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
            text-align: center;
            /* Pusatkan teks dalam modal body */
        }

        .modal-header {
            border-bottom: none;
            /* Hilangkan garis pemisah header */
            padding-bottom: 0;
        }

        .modal-title {
            font-weight: bold;
            color: #333;
            font-size: 1.3rem;
        }

        .modal-body {
            font-size: 1rem;
            line-height: 1.6;
            color: #555;
            padding-top: 10px;
            /* Sesuaikan padding agar tidak terlalu mepet dengan judul */
        }

        .modal-header {
            border-bottom: none;
            padding-bottom: 0;
            /* --- Perubahan Kunci di Sini --- */
            display: flex;
            justify-content: center;
            /* <--- INI yang memusatkan h5 secara horizontal */
            align-items: center;
            /* Untuk memusatkan vertikal jika ada elemen lain */
            /* --- Akhir Perubahan Kunci --- */
        }

        /* Media Queries untuk Responsif */
        @media (max-width: 575.98px) {
            .login-box {
                padding: 20px;
            }

            .text-login p {
                font-size: 0.9rem;
            }

            .info-icon-container {
                top: 10px;
                left: 10px;
            }

            .info-icon-container .fa-circle-exclamation {
                font-size: 1.2rem !important;
                /* Penting agar override inline style */
            }

            .modal-title {
                font-size: 1.1rem;
            }

            .modal-body {
                font-size: 0.9rem;
            }
        }

        @media (max-width: 767.98px) {
            .login-box {
                max-width: 90%;
            }

            .logo-login img {
                max-height: 150px;
            }
        }

        @media (min-width: 768px) and (max-width: 991.98px) {
            .login-box {
                max-width: 400px;
            }

            .text-login p {
                font-size: 0.95rem;
            }
        }

        @media (min-width: 992px) {
            .login-box {
                max-width: 380px;
            }
        }
    </style>
</head>

<body class="d-flex justify-content-center align-items-center min-vh-100">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-10 col-md-8 col-lg-5 col-xl-4 bg-white border rounded px-4 py-3 login-box">
                <div class="info-icon-container">
                    <i id="infoIcon" class="fas fa-circle-exclamation text-secondary"
                        style="font-size: 1.5rem; cursor: pointer;" title="Info Login"></i>
                </div>

                <div class="logo-login content-center text-center">
                    <img src="{{ asset('img/logo.png') }}" alt="Logo">
                </div>
                <div class="text-login text-center">
                    <p>Selamat Datang di Form Login <br> Sistem Arsip Digital Sekretariat BAPENDA</p>
                </div>
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form action="" method="POST">
                    @csrf

                    <div class="mb-3">
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-fw fa-user"></i>
                            </span>
                            <input type="text" name="name" value="{{ old('name') }}" class="form-control"
                                placeholder="Username ..." required maxlength="18">
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-fw fa-lock"></i>
                            </span>
                            <input type="password" name="password" class="form-control" placeholder="Password ..."
                                required maxlength="18">
                        </div>
                    </div>

                    <div class="mb-3 d-grid">
                        <button name="submit" type="submit" class="btn btn-primary">Login</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="loginInfoModal" tabindex="-1" aria-labelledby="infoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" id="modalContent">
                <div class="modal-header">
                    <h5 class="modal-title text-center" id="infoModalLabel">Informasi Login Pertama Kali</h5>
                </div>
                <br>
                <div class="modal-body">
                    <p>
                        Jika ini adalah pertama kali Anda mengakses sistem, harap perhatikan detail berikut:
                    </p>
                    <p>
                        Gunakan <strong>NIP Anda</strong> sebagai <strong>Username</strong>.
                    </p>
                    <p>
                        <strong>Password Default</strong> Anda adalah <strong>123456</strong>.
                    </p>
                    <p>
                        Untuk menjaga keamanan akun Anda, sangat wajib untuk <strong>Mengubah Kata Sandi
                            Awal(default)</strong> segera
                        setelah Anda berhasil masuk ke sistem.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-A3rJD856KowSb7dwlZdYEkO39Gagi7vIsF0jrRAoQmDKKtQBHUuLZ9AsSv4jD4Xa" crossorigin="anonymous">
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const infoIcon = document.getElementById('infoIcon');
            // Inisialisasi modal Bootstrap
            const loginInfoModal = new bootstrap.Modal(document.getElementById('loginInfoModal'));
            const modalElement = document.getElementById('loginInfoModal'); // Referensi ke elemen modal utama

            let hideModalTimeout; // Variabel untuk menyimpan timeout

            // Fungsi untuk menampilkan modal
            function showTheModal() {
                clearTimeout(hideModalTimeout); // Batalkan setiap timeout yang mungkin sedang berjalan
                loginInfoModal.show();
            }

            // Fungsi untuk menyembunyikan modal setelah penundaan
            function hideTheModalAfterDelay() {
                // Set timeout, ini akan berjalan kecuali dibatalkan oleh showTheModal()
                hideModalTimeout = setTimeout(() => {
                    loginInfoModal.hide();
                }, 300); // Penundaan 300ms
            }

            // Event listener saat kursor masuk ke ikon
            infoIcon.addEventListener('mouseenter', showTheModal);
            // Event listener saat kursor keluar dari ikon
            infoIcon.addEventListener('mouseleave', hideTheModalAfterDelay);

            // Event listener saat kursor masuk ke modal itu sendiri (penting untuk mencegah kedipan)
            modalElement.addEventListener('mouseenter', showTheModal);
            // Event listener saat kursor keluar dari modal
            modalElement.addEventListener('mouseleave', hideTheModalAfterDelay);
        });
    </script>
</body>

</html>
