@extends('layouts.dashboard')

@section('title', 'Ganti Password')

@section('content')
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h3 class="m-0 font-weight-bold text-primary">Ganti Password</h3>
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

                <form method="POST" action="{{ route('profil.password') }}">
                    @csrf
                    <div class="card mx-auto" style="max-width: 500px;">
                        <div class="card-body text-left">
                            <div class="form-group">
                                <label for="current_password">Password Saat Ini</label>
                                <input type="password" name="current_password" id="current_password"
                                    class="form-control @error('current_password') is-invalid @enderror" required>
                                @error('current_password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="password_baru">Password Baru</label>
                                <input type="password" name="password_baru" id="password_baru"
                                    class="form-control @error('password_baru') is-invalid @enderror" required>
                                @error('password_baru')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="password_baru_confirmation">Konfirmasi Password Baru</label>
                                <input type="password" name="password_baru_confirmation" id="password_baru_confirmation"
                                    class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block mt-3">Ganti Password</button>
                            <a href="{{ route('profil.show') }}" class="btn btn-secondary btn-block mt-2">Batal</a>
                        </div>
                    </div>
                </form>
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
        });
    </script>
@endsection
