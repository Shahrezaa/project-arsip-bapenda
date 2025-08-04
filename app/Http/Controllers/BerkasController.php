<?php

namespace App\Http\Controllers;

use App\Exports\ExportRekap;
use Illuminate\Http\Request;
use App\Models\Berkas;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RekapBerkasExport;
use App\Models\Kategori;
use ZipArchive;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BerkasController extends Controller
{
    private $requiredKategori = [
        'sk-pangkat',
        'sk-jabatan',
        'sk-kenaikan-gaji-berkala',
        'ktp',
        'ijazah',
        'npwp',
        'buku-tabungan',
    ];

    private $kategoriMap = [
        'sk-pangkat' => 'SK Pangkat',
        'sk-jabatan' => 'SK Jabatan',
        'sk-kenaikan-gaji-berkala' => 'SK Kenaikan Gaji Berkala',
        'ktp' => 'KTP',
        'ijazah' => 'Ijazah',
        'npwp' => 'NPWP',
        'buku-tabungan' => 'Buku Tabungan',
        'lain-lain' => 'Lain-lain',
    ];

    /**
     * Metode untuk menampilkan detail satu dokumen.
     * Dipanggil oleh route 'berkas.show'.
     *
     * @param int $id ID dari dokumen yang akan ditampilkan.
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        // Mencari dokumen berdasarkan ID.
        // Eager load relasi 'user' dan 'kategori' untuk menghindari N+1 problem
        // dan agar data user/kategori bisa diakses di view.
        $berkas = Berkas::with(['user', 'kategori'])->findOrFail($id);

        // Mengirim data dokumen ke view.
        // Anda perlu membuat file view ini, misalnya di resources/views/berkas/detail.blade.php
        return view('berkas.detail', compact('berkas'));
    }

    public function index()
    {
        $userId = Auth::id();
        $pegawai = Auth::user();
        $userRole = $pegawai->role;
        $isEditableKeterangan = ($userRole === 'pegawai');

        $berkasGrouped = Berkas::where('user_id', $userId)
                               ->get()
                               ->groupBy('kategori_slug');

        $isLengkap = $this->checkBerkasKelengkapan($userId);

        // Format berkas untuk ditampilkan di frontend dengan public URL
        $formattedBerkasGrouped = [];
        foreach ($this->kategoriMap as $slug => $name) {
            $formattedBerkasGrouped[$slug] = ($berkasGrouped[$slug] ?? collect())->map(function ($berkas) {
                return [
                    'id' => $berkas->id,
                    'original_filename' => $berkas->original_filename,
                    'mime_type' => $berkas->mime_type,
                    'stored_path' => Storage::url($berkas->stored_path),
                    'keterangan' => $berkas->keterangan,
                    'isTemp' => false,
                ];
            })->toArray();
        }

        // Perbaikan di baris ini: Tambahkan 'berkasGrouped' ke compact
        return view('pegawai.berkas', compact('formattedBerkasGrouped', 'isEditableKeterangan', 'isLengkap', 'pegawai', 'berkasGrouped'))
               ->with('kategoriMap', $this->kategoriMap);
    }

    public function showUserBerkas($userId)
    {
        $pegawai = User::findOrFail($userId);
        $userRole = Auth::user()->role;

        // Admin/SuperAdmin bisa mengedit keterangan dan mengupload/menghapus berkas orang lain
        $isEditableKeterangan = (Auth::user()->id == $userId || $userRole === 'admin' || $userRole === 'superAdmin');

        $berkasGrouped = Berkas::where('user_id', $userId)
                               ->get()
                               ->groupBy('kategori_slug');

        $isLengkap = $this->checkBerkasKelengkapan($userId);

        // Format berkas untuk ditampilkan di frontend dengan public URL
        $formattedBerkasGrouped = [];
        foreach ($this->kategoriMap as $slug => $name) {
            $formattedBerkasGrouped[$slug] = ($berkasGrouped[$slug] ?? collect())->map(function ($berkas) {
                return [
                    'id' => $berkas->id,
                    'original_filename' => $berkas->original_filename,
                    'mime_type' => $berkas->mime_type,
                    'stored_path' => Storage::url($berkas->stored_path),
                    'keterangan' => $berkas->keterangan,
                    'isTemp' => false,
                ];
            })->toArray();
        }

        // Perbaikan di baris ini: Tambahkan 'berkasGrouped' ke compact
        return view('admin.berkas_pegawai_detail', compact('formattedBerkasGrouped', 'pegawai', 'isEditableKeterangan', 'isLengkap', 'berkasGrouped'))
               ->with('kategoriMap', $this->kategoriMap);
    }

    public function submitAllChanges(Request $request)
    {
        // Menambahkan validasi untuk custom_filename
        $request->validate([
            'target_user_id' => 'required|exists:users,id',
            'uploads' => 'nullable|array',
            'uploads.*.file' => 'required|file|mimes:pdf,jpg,jpeg,png,gif|max:2048',
            'uploads.*.kategori' => 'required|string|in:' . implode(',', array_keys($this->kategoriMap)),
            'uploads.*.keterangan' => 'nullable|string|max:1000',
            'uploads.*.custom_filename' => 'required|string|max:255', // Validasi nama file kustom
            'deletions' => 'nullable|array',
            'deletions.*' => 'exists:berkas,id',
            'keterangan_updates' => 'nullable|array',
            'keterangan_updates.*' => 'nullable|string|max:1000',
        ]);

        $targetUserId = $request->input('target_user_id');
        $user = Auth::user();
        $pegawai = User::find($targetUserId);

        if (!($user->id == $targetUserId || $user->role === 'admin' || $user->role === 'superAdmin')) {
            return response()->json(['message' => 'Anda tidak memiliki izin untuk melakukan aksi ini.'], 403);
        }

        DB::beginTransaction();
        try {
            // Proses Deletions
            if ($request->has('deletions') && is_array($request->input('deletions'))) {
                foreach ($request->input('deletions') as $fileId) {
                    $berkas = Berkas::where('id', $fileId)->where('user_id', $targetUserId)->first();
                    if ($berkas) {
                        if (Storage::disk('public')->exists($berkas->stored_path)) {
                            Storage::disk('public')->delete($berkas->stored_path);
                        }
                        $berkas->delete();
                    }
                }
            }

            // Proses Uploads
            // Menggunakan $request->allFiles() untuk mendapatkan file yang diupload
            // dan $request->input() untuk mendapatkan data terkait dari array 'uploads'
            $uploadedFilesData = $request->input('uploads'); // Data non-file dari array 'uploads'
            $files = $request->allFiles(); // Semua file yang diupload

            if (isset($files['uploads']) && is_array($files['uploads'])) {
                foreach ($files['uploads'] as $index => $uploadedFileArray) {
                    // Pastikan ada file yang diupload dan data terkaitnya
                    if (isset($uploadedFileArray['file']) && $uploadedFileArray['file']->isValid()) {
                        $file = $uploadedFileArray['file'];
                        $kategoriSlug = $uploadedFilesData[$index]['kategori'];
                        $keterangan = $uploadedFilesData[$index]['keterangan'] ?? null;
                        $customFilename = $uploadedFilesData[$index]['custom_filename']; // Ambil nama file kustom dari frontend

                        $folderPath = 'berkas_pegawai/' . $targetUserId . '/' . $kategoriSlug;
                        $storedPath = $file->storeAs($folderPath, $customFilename, 'public'); // Simpan dengan nama kustom

                        Berkas::create([
                            'user_id' => $targetUserId,
                            'kategori_slug' => $kategoriSlug,
                            'original_filename' => $customFilename, // Simpan nama file yang sudah diformat
                            'stored_path' => $storedPath,
                            'mime_type' => $file->getMimeType(),
                            'file_size' => $file->getSize(),
                            'keterangan' => $keterangan,
                        ]);
                    }
                }
            }

            // Proses Update Keterangan
            if ($request->has('keterangan_updates') && is_array($request->input('keterangan_updates'))) {
                foreach ($request->input('keterangan_updates') as $fileId => $keterangan) {
                    $berkas = Berkas::where('id', $fileId)->where('user_id', $targetUserId)->first();
                    if ($berkas) {
                        $berkas->update(['keterangan' => $keterangan]);
                    }
                }
            }

            // Update status kelengkapan berkas user
            $this->updateUserBerkasStatus($targetUserId);
            $isLengkap = $this->checkBerkasKelengkapan($targetUserId);

            // Ambil semua berkas terbaru untuk user tersebut setelah semua perubahan
            $updatedBerkas = Berkas::where('user_id', $targetUserId)->get()->groupBy('kategori_slug');

            // Format data berkas untuk dikirim ke frontend dengan public URL
            $formattedBerkas = [];
            foreach ($this->kategoriMap as $slug => $name) {
                $formattedBerkas[$slug] = ($updatedBerkas[$slug] ?? collect())->map(function ($berkas) {
                    return [
                        'id' => $berkas->id,
                        'original_filename' => $berkas->original_filename,
                        'mime_type' => $berkas->mime_type,
                        'stored_path' => Storage::url($berkas->stored_path),
                        'keterangan' => $berkas->keterangan,
                        'isTemp' => false,
                    ];
                })->toArray();
            }

            DB::commit();

            return response()->json([
                'message' => 'Perubahan berkas berhasil disimpan.',
                'updated_berkas' => $formattedBerkas,
                'is_lengkap' => $isLengkap,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error submitting berkas changes: " . $e->getMessage());
            return response()->json(['message' => 'Gagal menyimpan perubahan berkas: ' . $e->getMessage()], 500);
        }
    }

    public function uploadFile(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png,gif|max:2048',
            'kategori' => 'required|string|in:' . implode(',', array_keys($this->kategoriMap)),
            'target_user_id' => 'nullable|integer|exists:users,id',
            'keterangan' => 'nullable|string|max:1000',
        ]);

        $userId = Auth::id();
        // Mengganti hasRole() dengan pemeriksaan kolom 'role'
        if (Auth::user()->role === 'admin' || Auth::user()->role === 'superAdmin') {
            if ($request->has('target_user_id') && $request->input('target_user_id') != $userId) {
                $userId = $request->input('target_user_id');
            }
        }
        
        if (!$userId) {
            return response()->json(['message' => 'User not authenticated.'], 401);
        }

        $user = User::find($userId);
        $userName = $user->name;

        $file = $request->file('file');
        $kategoriSlug = $request->input('kategori');
        $keterangan = $request->input('keterangan');

        $kategoriDisplayName = $this->kategoriMap[$kategoriSlug] ?? $kategoriSlug;

        $cleanUserName = Str::slug($userName);
        $cleanKategoriName = Str::slug($kategoriDisplayName);
        $extension = $file->getClientOriginalExtension();
        $newFilename = "{$cleanUserName}-{$cleanKategoriName}-" . time() . "-" . Str::random(8) . ".{$extension}";

        $folderPath = 'berkas_pegawai/' . $userId . '/' . $kategoriSlug;
        $storedPath = $file->storeAs($folderPath, $newFilename, 'public');

        $berkas = Berkas::create([
            'user_id' => $userId,
            'kategori_slug' => $kategoriSlug,
            'original_filename' => $newFilename,
            'stored_path' => $storedPath,
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'keterangan' => $keterangan,
        ]);

        $this->updateUserBerkasStatus($userId);

        return response()->json([
            'message' => 'File berhasil diunggah.',
            'file' => [
                'id' => $berkas->id,
                'original_filename' => $berkas->original_filename,
                'stored_path' => Storage::url($berkas->stored_path),
                'mime_type' => $berkas->mime_type,
                'keterangan' => $berkas->keterangan,
            ]
        ], 200);
    }

    public function deleteFile($id)
    {
        $berkas = Berkas::findOrFail($id);

        // Mengganti hasRole() dengan pemeriksaan kolom 'role'
        if ($berkas->user_id !== Auth::id() && !(Auth::user()->role === 'admin' || Auth::user()->role === 'superAdmin')) {
            return response()->json(['message' => 'Anda tidak memiliki izin untuk menghapus berkas ini.'], 403);
        }

        $userId = $berkas->user_id;

        if (Storage::disk('public')->exists($berkas->stored_path)) {
            Storage::disk('public')->delete($berkas->stored_path);
        }

        $berkas->delete();

        $this->updateUserBerkasStatus($userId);

        return response()->json(['message' => 'Berkas berhasil dihapus.'], 200);
    }

    public function saveKeterangan(Request $request)
    {
        $request->validate([
            'kategori_slug' => 'required|string|in:' . implode(',', array_keys($this->kategoriMap)),
            'keterangan' => 'nullable|string|max:1000',
            'target_user_id' => 'nullable|integer|exists:users,id',
            'file_id' => 'required|integer|exists:berkas,id'
        ]);

        $userId = Auth::id();

        // Mengganti hasRole() dengan pemeriksaan kolom 'role'
        if (Auth::user()->role === 'admin' || Auth::user()->role === 'superAdmin') {
            if ($request->has('target_user_id') && $request->input('target_user_id') != $userId) {
                $userId = $request->input('target_user_id');
            }
        } else {
            if ($request->has('target_user_id') && $request->input('target_user_id') != Auth::id()) {
                return response()->json(['message' => 'Anda tidak memiliki izin untuk mengedit keterangan user lain.'], 403);
            }
        }

        $berkas = Berkas::where('id', $request->input('file_id'))
                        ->where('user_id', $userId)
                        ->first();

        if ($berkas) {
            $berkas->update(['keterangan' => $request->input('keterangan')]);
            return response()->json(['message' => 'Keterangan berhasil disimpan.'], 200);
        } else {
            return response()->json(['message' => 'Berkas tidak ditemukan.'], 404);
        }
    }

    private function checkBerkasKelengkapan($userId)
    {
        $uploadedSlugs = Berkas::where('user_id', $userId)
                               ->distinct()
                               ->pluck('kategori_slug')
                               ->toArray();

        foreach ($this->requiredKategori as $requiredSlug) {
            if (!in_array($requiredSlug, $uploadedSlugs)) {
                return false;
            }
        }
        return true;
    }

    private function updateUserBerkasStatus($userId)
    {
        $user = User::find($userId);
        if ($user) {
            $user->lengkap_berkas = $this->checkBerkasKelengkapan($userId);
            $user->save();
        }
    }

    public function kelolaBerkas(Request $request)
    {
        // Dapatkan semua kategori dokumen unik dari tabel berkas
        $kategoris = Berkas::distinct()->pluck('kategori_slug')->filter()->sort()->values();
        // Dapatkan semua bidang unik dari tabel user (pegawai)
        $bidangs = User::distinct()->pluck('bidang')->filter()->sort()->values();

        // Query dasar untuk mengambil berkas, termasuk relasi user
        $query = Berkas::with('user')->orderBy('created_at', 'desc');

        // Filter kategori
        if ($request->filled('kategori')) {
            $query->where('kategori_slug', $request->kategori);
        }

        // Filter bidang (melalui relasi user)
        if ($request->filled('bidang')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('bidang', $request->bidang);
            });
        }

        // Pencarian Nama atau NIP (melalui relasi user)
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->whereHas('user', function ($q) use ($searchTerm) {
                $q->where('name', 'like', '%' . $searchTerm . '%')
                  ->orWhere('nip', 'like', '%' . $searchTerm . '%');
            });
        }

        $berkas = $query->paginate(15); // Sesuaikan jumlah item per halaman

        return view('admin.kelolaberkas', compact('berkas', 'kategoris', 'bidangs'));
    }

public function downloadAllBerkas(Request $request)
{
    $query = Berkas::with('user');

    if ($request->filled('kategori')) {
        $query->where('kategori_slug', $request->kategori);
    }

    if ($request->filled('bidang')) {
        $query->whereHas('user', function ($q) use ($request) {
            $q->where('bidang', $request->bidang);
        });
    }

    if ($request->filled('search')) {
        $searchTerm = strtolower($request->search);
        $query->whereHas('user', function ($q) use ($searchTerm) {
            $q->whereRaw('LOWER(name) LIKE ?', ["%$searchTerm%"])
              ->orWhereRaw('LOWER(nip) LIKE ?', ["%$searchTerm%"]);
        });
    }

    $filesToDownload = $query->get();

    if ($filesToDownload->isEmpty()) {
        return back()->with('error', 'Tidak ada berkas yang cocok dengan filter untuk diunduh.');
    }

    // Nama utama ZIP
    $mainFolderName = $request->filled('bidang') ? Str::slug($request->bidang, '_') : 'berkas_pegawai';
    $zipFileName = $mainFolderName . '_' . now()->format('Ymd_His') . '.zip';
    $tempDir = storage_path('app/temp');

    if (!file_exists($tempDir)) {
        mkdir($tempDir, 0775, true);
    }

    $zipFilePath = $tempDir . '/' . $zipFileName;

    $zip = new \ZipArchive;

    if ($zip->open($zipFilePath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === TRUE) {
        $filesAdded = 0;

        foreach ($filesToDownload as $file) {
            $relativePath = $file->stored_path;

            if (!Storage::disk('public')->exists($relativePath)) {
                Log::warning("❌ Tidak ditemukan di storage: $relativePath");
                continue;
            }

            $fullDiskPath = Storage::disk('public')->path($relativePath);
            if (!file_exists($fullDiskPath)) {
                Log::warning("❌ Tidak ditemukan secara fisik: $fullDiskPath");
                continue;
            }

            $user = $file->user;
            $nama = Str::slug($user->name ?? 'user', '_');
            $nip = $user->nip ?? 'unknown';
            $kategori = Str::slug($file->kategori_slug ?? 'tanpa_kategori', '_');
            $bidang = Str::slug($user->bidang ?? 'tanpa_bidang', '_');
            $ext = pathinfo($file->original_filename ?? basename($relativePath), PATHINFO_EXTENSION);

            // Nama file: nama_nip_kategori.ext
            $fileName = "{$nama}_{$nip}_{$kategori}.{$ext}";

            // Struktur dalam ZIP
            // Contoh: berkas_pegawai/bidang/kategori/nama_nip_kategori.ext
            if ($request->filled('bidang')) {
    // Jika filter bidang aktif, cukup: kategori/nama_file
    $pathInZip = $mainFolderName . '/' . $kategori . '/' . $fileName;
} else {
    // Jika tidak ada filter bidang, tetap: bidang/kategori/nama_file
    $pathInZip = $mainFolderName . '/' . $bidang . '/' . $kategori . '/' . $fileName;
}


            // Hindari overwrite
            $counter = 1;
            $originalPath = $pathInZip;
            while ($zip->locateName($pathInZip) !== false) {
                $pathInZip = preg_replace('/(\.\w+)$/', "_{$counter}$1", $originalPath);
                $counter++;
            }

            $zip->addFile($fullDiskPath, $pathInZip);
            $filesAdded++;
        }

        $zip->close();

        if ($filesAdded === 0) {
            if (file_exists($zipFilePath)) {
                unlink($zipFilePath);
            }
            return back()->with('error', 'Gagal membuat ZIP. Tidak ada file valid yang bisa dimasukkan.');
        }

        return response()->download($zipFilePath)->deleteFileAfterSend(true);
    } else {
        return back()->with('error', 'Gagal membuka ZIP file.');
    }
}

public function exportRekap(Request $request)
{
    return Excel::download(new ExportRekap($request), 'rekap_berkas.xlsx');
}

}