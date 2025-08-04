@extends('layouts.dashboard')

@section('title', 'Tambah Pegawai')

@section('content')

    <!-- Approach -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h3 class="m-0 font-weight-bold text-primary">Tambah Pegawai</h3>
        </div>
        <div class="card-body">
            <div class="container">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('simpan.pegawai') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Nama Pegawai</label>
                        <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
                    </div>

                    <div class="form-group">
                        <label>NIP</label>
                        <input type="text" name="nip" class="form-control" required maxlength="18"
                            value="{{ old('nip') }}">
                    </div>

                    {{-- Password Default tidak lagi diinputkan secara manual oleh admin --}}
                    {{-- <div class="form-group">
                        <label>Password Default</label>
                        <input type="password" name="password" class="form-control" required>
                    </div> --}}

                    <button type="submit" class="btn btn-primary mt-2">Simpan Pegawai</button>
                </form>
            </div>
        </div>
    </div>
@endsection
