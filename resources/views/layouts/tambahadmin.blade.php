@extends('layouts.dashboard')

@section('title', 'Tambah Admin')

@section('content')

    <style>
        .file-item .file-icon {
            font-size: 1.5rem;
            color: #6c757d;
            margin-right: 10px;
        }

        .file-item .file-name {
            flex-grow: 1;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            font-size: 0.9rem;
            color: #343a40;
            cursor: pointer;
            text-align: left;
        }

        /* Style untuk tombol kembali */
        .card-header-with-back {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
        }

        .back-button {
            margin-right: 15px;
            font-size: 1.5rem;
            color: #b2bad1;
            text-decoration: none;
        }

        .back-button:hover {
            color: #557cf1;
        }
    </style>
    <link href="{{ asset('sbadmin/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">

    <div class="card shadow mb-4">
        <div class="card-header py-3 card-header-with-back">
            <a href="{{ route('kelola.admin') }}" class="back-button">
                <i class="fas fa-arrow-circle-left"></i>
            </a>
            <h3 class="m-0 font-weight-bold text-primary">Tambah Admin</h3>
        </div>
        <div class="card-body">
            <div class="container">

                <form action="{{ route('simpan.admin') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                        <p><i>Password Minimal 6 Karakter</i> </p>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan Admin</button>
                </form>

            </div>
        </div>
    </div>
@endsection
