    @extends('layouts.dashboard') {{-- Sesuaikan dengan layout utama Anda --}}

    @section('title', 'Detail Dokumen')

    @section('content')
        <div class="container-fluid">

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h3 class="m-0 font-weight-bold text-primary">Detail Dokumen</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Keterangan:</strong> {{ $berkas->keterangan ?? 'Tidak ada keterangan' }}</p>
                            <p><strong>Nama File:</strong> {{ $berkas->original_filename }}</p>
                            <p><strong>Kategori:</strong> {{ $berkas->kategori_slug ?? 'N/A' }}</p>
                            <p><strong>Pengunggah:</strong> {{ $berkas->user->name ?? 'N/A' }}</p>
                            <p><strong>Tanggal Unggah:</strong> {{ $berkas->created_at->format('d M Y H:i') }}</p>
                            <p><strong>Ukuran File:</strong> {{ round($berkas->file_size / 1024, 2) }} KB</p>
                            <p><strong>Tipe MIME:</strong> {{ $berkas->mime_type }}</p>
                        </div>
                        <div class="col-md-6">
                            {{-- Anda bisa menambahkan preview file di sini jika memungkinkan --}}
                            {{-- Contoh untuk gambar: --}}
                            @if (Str::startsWith($berkas->mime_type, 'image/'))
                                <img src="{{ asset('storage/' . $berkas->stored_path) }}" class="img-fluid rounded"
                                    alt="Preview Dokumen">
                                {{-- Contoh untuk PDF: --}}
                            @elseif ($berkas->mime_type === 'application/pdf')
                                <div style="width: 100%; height: 500px;"> {{-- Container untuk viewer PDF yang responsif --}}
                                    <iframe src="{{ asset('storage/' . $berkas->stored_path) }}" width="100%"
                                        height="100%" style="border: none;"></iframe>
                                </div>
                            @else
                                <p>Tidak ada preview tersedia untuk tipe file ini.</p>
                                {{-- Tombol "Lihat File" sebelumnya ada di sini, sekarang dipindahkan ke luar blok @if/@elseif/@else --}}
                            @endif

                            {{-- Tombol "Lihat File" yang baru ditambahkan di luar blok preview agar selalu muncul --}}
                            <div class="mt-3"> {{-- Memberikan sedikit margin atas --}}
                                <a href="{{ asset('storage/' . $berkas->stored_path) }}" target="_blank"
                                    class="btn btn-primary">Lihat File (Full)</a>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <a href="{{ url()->previous() }}" class="btn btn-secondary">Kembali</a>
                    {{-- Tambahkan tombol download jika diperlukan --}}
                    {{-- <a href="{{ route('berkas.download', $berkas->id) }}" class="btn btn-success ml-2">Download</a> --}}
                </div>
            </div>
        </div>
    @endsection
