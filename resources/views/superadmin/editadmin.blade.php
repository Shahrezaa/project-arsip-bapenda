@extends('layouts.dashboard')

@section('title', 'Edit Admin')

@section('content')
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h3 class="m-0 font-weight-bold text-primary">Edit Admin</h3>
        </div>
        <div class="card-body">
            <div class="container">

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.update', $admin->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="name">Username</label>
                        <input type="text" name="name" id="name" class="form-control"
                            value="{{ old('name', $admin->name) }}" required>
                    </div>
                    {{-- Bidang Email DIHAPUS sesuai permintaan --}}
                    {{-- <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" class="form-control"
                            value="{{ old('email', $admin->email) }}" required>
                    </div> --}}
                    <div class="form-group">
                        <label for="password">Password (Biarkan kosong jika tidak ingin mengubah)</label>
                        <input type="password" name="password" id="password" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="password_confirmation">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-primary mt-3">Update Admin</button>
                </form>

            </div>
        </div>
    </div>
@endsection
