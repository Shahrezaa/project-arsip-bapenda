@extends('layouts.dashboard')

@section('title', 'upload file')

@section('content')

    <link href="{{ asset('sbadmin/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">

    <style>
        .breadcrumb-icon::before {
            content: "📁";
            margin-right: 0.25rem;
            display: inline-block;
            vertical-align: middle;
        }
    </style>

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tambah Data</h1>
    </div>

    <div class="d-flex flex-column mb-3">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Dokumen</h6>
            </div>

            <div class="card-body">
                <div class="d-flex mb-4">
                    <a href="{{ route('kelola.berkas') }}" class="btn btn-light text-secondary shadow-sm">
                        <i class="fas fa-arrow-left mr-1"></i>
                        Kelola Berkas
                    </a>
                </div>

                <form action="{{ route('berkas.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group row">
                        <label for="judul" class="col-md-4 col-form-label text-md-left text-dark font-weight-bold">Judul
                            Dokumen</label>
                        <div class="col-md-8">
                            <input type="text" id="judul" name="judul"
                                class="form-control rounded-sm focus-green-border" />
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="kategori"
                            class="col-md-4 col-form-label text-md-left text-dark font-weight-bold d-flex align-items-center">
                            <span class="breadcrumb-icon" aria-hidden="true"></span>
                            Kategori
                        </label>
                        <div class="col-md-8">
                            <select id="kategori" name="kategori" class="form-control rounded-sm focus-green-border">
                                <option value="KTP" selected>KTP</option>
                                <option value="NPWP">NPWP</option>
                                <option value="SIM">SIM</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="tglupload" class="col-md-4 col-form-label text-md-left text-dark font-weight-bold">Tgl.
                            Upload</label>
                        <div class="col-md-8">
                            <input type="date" id="tglupload" name="tglupload" value="11-07-2025"
                                placeholder="DD-MM-YYYY" class="form-control rounded-sm focus-green-border"
                                style="max-width: 200px;" />
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-4 col-form-label text-md-left text-dark font-weight-bold">Add File</label>
                        <div class="col-md-8">
                            <input type="file" name="file" class="form-control-file" required>
                            <p class="mt-1">Maksimal File 2MB!</p>
                        </div>
                    </div>


                    <div class="form-group row">
                        <div class="col-md-8">
                            <button type="submit" class="btn btn-primary shadow">
                                Simpan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>


    @push('scripts')
        <script></script>

        <style>
            .rounded-sm {
                border-radius: 0.25rem !important;
            }

            .form-control.focus-green-border:focus {
                border-color: #28a745;
                box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
            }

            .btn.shadow {
                box-shadow: 0 .125rem .25rem rgba(0, 0, 0, .075) !important;
            }

            .btn.shadow-sm {
                box-shadow: 0 .05rem .1rem rgba(0, 0, 0, .075) !important;
            }
        </style>
    @endpush
@endsection
</div>
