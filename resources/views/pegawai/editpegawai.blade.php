@extends('layouts.dashboard')

@section('title', 'Edit Profil Pegawai')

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

    <div class="card shadow mb-4">
        <div class="card-header py-3 card-header-with-back">
            <a href="{{ route('profil.pegawai') }}" class="back-button">
                <i class="fas fa-arrow-circle-left"></i>
            </a>
            <h3 class="m-0 font-weight-bold text-primary">Edit Profil Pegawai</h3>
        </div>
        <div class="card-body">
            <div class="container mt-4">

                <form action="{{ route('pegawai.update', $pegawai->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="name">Nama</label>
                        <input type="text" name="name" id="name" class="form-control"
                            value="{{ old('name', $pegawai->name) }}" required>
                    </div>

                    <div class="form-group">
                        <label for="nip">NIP</label>
                        <input type="text" name="nip" id="nip" class="form-control"
                            value="{{ old('nip', $pegawai->nip) }}" required maxlength="18">
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" class="form-control"
                            value="{{ old('email', $pegawai->email) }}">
                    </div>

                    <div class="form-group">
                        <label for="no_hp">No HP</label>
                        <input type="text" name="no_hp" id="no_hp" class="form-control"
                            value="{{ old('no_hp', $pegawai->no_hp) }}">
                    </div>

                    <div class="form-group">
                        <label for="alamat">Alamat</label>
                        <input type="text" name="alamat" id="alamat" class="form-control"
                            value="{{ old('alamat', $pegawai->alamat) }}">
                    </div>

                    <div class="form-group">
                        <label for="jabatan">Jabatan</label>
                        <input type="text" name="jabatan" id="jabatan" class="form-control"
                            value="{{ old('jabatan', $pegawai->jabatan) }}">
                    </div>

                    <div class="form-group">
                        <label>Bidang</label>
                        <select name="bidang" class="form-control" required>
                            <option value="">-- Pilih Bidang --</option>
                            <option value="Sekretariat"
                                {{ old('bidang', $pegawai->bidang) == 'Sekretariat' ? 'selected' : '' }}>
                                Sekretariat</option>
                            <option value="Pajak Daerah 1"
                                {{ old('bidang', $pegawai->bidang) == 'Pajak Daerah 1' ? 'selected' : '' }}>Pajak
                                Daerah 1</option>
                            <option value="Pajak Daerah 2"
                                {{ old('bidang', $pegawai->bidang) == 'Pajak Daerah 2' ? 'selected' : '' }}>Pajak
                                Daerah 2</option>
                            <option value="Pengendalian Pajak Daerah(DALJAK)"
                                {{ old('bidang', $pegawai->bidang) == 'Pengendalian Pajak Daerah(DALJAK)' ? 'selected' : '' }}>
                                Pengendalian Pajak Daerah(DALJAK)</option>
                            <option value="P3D" {{ old('bidang', $pegawai->bidang) == 'P3D' ? 'selected' : '' }}>
                                P3D</option>
                            <option value="UPT 1" {{ old('bidang', $pegawai->bidang) == 'UPT 1' ? 'selected' : '' }}>
                                UPT 1</option>
                            <option value="UPT 2" {{ old('bidang', $pegawai->bidang) == 'UPT 2' ? 'selected' : '' }}>
                                UPT 2</option>
                            <option value="UPT 3" {{ old('bidang', $pegawai->bidang) == 'UPT 3' ? 'selected' : '' }}>
                                UPT 3</option>
                            <option value="UPT 4" {{ old('bidang', $pegawai->bidang) == 'UPT 4' ? 'selected' : '' }}>
                                UPT 4</option>
                            <option value="UPT 5" {{ old('bidang', $pegawai->bidang) == 'UPT 5' ? 'selected' : '' }}>
                                UPT 5</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success mt-3">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
@endsection
