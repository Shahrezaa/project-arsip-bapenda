@php
    $user = Auth::user();
    $nama = $user->name;
    $profilLengkap = $user->email && $user->no_hp && $user->jabatan && $user->alamat && $user->bidang;
@endphp

@if ($user->role === 'pegawai' && ($user->is_default_password || !$profilLengkap))
    <div class="modal fade" id="passwordChangeWarningModal" tabindex="-1" role="dialog"
        aria-labelledby="passwordChangeWarningModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-warning text-white">
                    <h5 class="modal-title" id="passwordChangeWarningModalLabel">
                        <i class="fas fa-exclamation-triangle mr-2"></i> Peringatan Keamanan!
                    </h5>
                </div>
                <div class="modal-body">
                    <p>Halo, <strong>{{ $nama }}</strong>!</p>
                    @if ($user->is_default_password)
                        <p>Anda masih menggunakan kata sandi bawaan (default). Demi keamanan akun Anda, segera ganti
                            kata sandi Anda.</p>
                    @endif

                    @if (!$profilLengkap)
                        <p>Profil Anda belum lengkap. Silakan lengkapi data diri Anda terlebih dahulu sebelum mengakses
                            sistem.</p>
                    @endif
                </div>
                <div class="modal-footer">
                    <a href="{{ route('pegawai.profil') }}" class="btn btn-primary" id="btnGantiPassword">
                        Lengkapi Profil dan Ganti Password
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Locking saat modal aktif --}}
    <style>
        body.modal-open #content>*:not(.modal),
        body.modal-open .navbar,
        body.modal-open #accordionSidebar {
            pointer-events: none;
            opacity: 0.4;
        }
    </style>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var passwordChangeWarningModal = new bootstrap.Modal(document.getElementById(
                    'passwordChangeWarningModal'), {
                    backdrop: 'static',
                    keyboard: false
                });

                passwordChangeWarningModal.show();
            });
        </script>
    @endpush
@endif
