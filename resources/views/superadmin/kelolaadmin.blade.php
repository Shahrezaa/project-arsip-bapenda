@extends('layouts.dashboard')

@section('title', 'Kelola Admin')

@section('content')
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h3 class="m-0 font-weight-bold text-primary">Kelola Admin</h3>
        </div>
        <div class="card-body">
            <div class="mt-4">

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="row">
                    @forelse ($admins as $admin)
                        <div class="col-md-3 mb-4 text-center">
                            <div class="card shadow-sm">
                                <div class="card-body">
                                    <h5 class="card-title">{{ $admin->name }}</h5>
                                    <p class="card-text">{{ $admin->email }}</p>
                                    <a href="{{ route('admin.edit', $admin->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('admin.hapus', $admin->id) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus admin ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p>Tidak ada admin yang terdaftar.</p>
                    @endforelse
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
        });
    </script>
@endsection
