<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Berkas; // Tambahkan ini
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // Kategori berkas yang dianggap 'wajib' untuk kelengkapan (harus sama dengan di BerkasController)
    private $requiredKategori = [
        'sk-pangkat',
        'sk-jabatan',
        'sk-kenaikan-gaji-berkala',
        'ktp',
        'ijazah',
        'npwp',
        'buku-tabungan',
    ];

    // ... metode lain seperti editPegawai, updatePegawai, hapusPegawai ...

    /**
     * Memeriksa kelengkapan berkas untuk seorang user.
     * Ini duplikasi dari BerkasController, pertimbangkan membuat Trait atau Service.
     * @param int $userId
     * @return bool
     */
    private function checkBerkasKelengkapan($userId)
    {
        $uploadedSlugs = Berkas::where('user_id', $userId)
                                ->distinct()
                                ->pluck('kategori_slug')
                                ->toArray();

        foreach ($this->requiredKategori as $requiredSlug) {
            if (!in_array($requiredSlug, $uploadedSlugs)) {
                return false; // Ada kategori wajib yang belum diunggah
            }
        }
        return true; // Semua kategori wajib sudah diunggah
    }

        public function hapusPegawai($id)
{
    $pegawai = User::where('role', 'pegawai')->findOrFail($id);

    // Hapus foto jika ada
    if ($pegawai->foto && file_exists(public_path('foto/' . $pegawai->foto))) {
        unlink(public_path('foto/' . $pegawai->foto));
    }

    $pegawai->delete();

    return redirect()->route('profil.pegawai')->with('success', 'Pegawai berhasil dihapus.');
}

public function editPegawai($id)
{
    $pegawai = User::findOrFail($id);
    return view('pegawai.editpegawai', compact('pegawai'));
}

public function updatePegawai(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:100',
        'email' => 'nullable|email|max:255', 
        'no_hp' => 'nullable|string|max:20', 
        'alamat' => 'nullable|string|max:255', 
        'jabatan' => 'nullable|string|max:100', 
        'bidang' => 'required|string|max:100',
        'nip' => 'required|unique:users,nip,' . $id,
        'lengkap' => 'boolean', 
        
    ]);

    $pegawai = User::findOrFail($id);
    $pegawai->update([
        'name' => $request->name,
        'email' => $request->email, 
        'no_hp' => $request->no_hp, 
        'alamat' => $request->alamat, 
        'jabatan' => $request->jabatan, 
        'bidang' => $request->bidang,
        'nip' => $request->nip,
        'lengkap' => $request->has('lengkap'), 
    ]);

    return redirect()->route('profil.pegawai')->with('success', 'Profil pegawai berhasil diperbarui.');
}

    public function changePasswordPegawai(Request $request)
    {
        // Log request data untuk debugging
        Log::info('changePasswordPegawai request:', $request->all());

        $request->validate([
            'password_baru' => 'required|string|min:8|max:18|confirmed',
        ], [
            'password_baru.required' => 'Password baru wajib diisi.',
            'password_baru.min' => 'Password baru minimal 8 karakter.',
            'password_baru.max' => 'Password baru maksimal 18 karakter.',
            'password_baru.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        // Log user sebelum update
        Log::info('User before password update:', ['id' => $user->id, 'is_default_password' => $user->is_default_password]);

        $user->password = Hash::make($request->password_baru);
        $user->is_default_password = false; // <<< INI YANG PENTING: Set ke false setelah ganti password
        $user->save();

        // Log user setelah update
        Log::info('User after password update and save:', ['id' => $user->id, 'is_default_password' => $user->is_default_password]);

        // Penting: Perbarui objek pengguna yang diautentikasi dalam sesi
        Auth::login($user); 
        Log::info('User re-authenticated in session:', ['id' => Auth::user()->id, 'is_default_password' => Auth::user()->is_default_password]);


        return back()->with('success', 'Password berhasil diubah.');
    }

        public function updateProfil(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $request->validate([
            'name' => 'nullable|string|max:100',
            'nip' => 'nullable|string|max:18',
            'email' => 'nullable|email',
            'no_hp' => 'nullable|string|max:20',
            'jabatan' => 'nullable|string|max:100',
            'alamat' => 'nullable|string|max:255',
            'bidang' => 'nullable|string|max:100',
            'foto_hidden' => 'nullable|string', // Validasi untuk data URL dari JS
        ]);

        $user->name = $request->name;
        $user->nip = $request->nip;
        $user->email = $request->email;
        $user->no_hp = $request->no_hp;
        $user->jabatan = $request->jabatan;
        $user->alamat = $request->alamat;
        $user->bidang = $request->bidang;

        // --- Logika Penanganan Foto ---
        // Periksa apakah ada data URL foto yang dikirim dari JavaScript
        if ($request->filled('foto_hidden')) {
            $data = $request->input('foto_hidden');

            // Hapus foto lama jika ada dan file-nya memang ada di storage
            if ($user->foto && Storage::disk('public')->exists('foto_profil/' . $user->foto)) {
                Storage::disk('public')->delete('foto_profil/' . $user->foto);
            }

            // Pastikan data adalah base64 encoded string dengan prefix 'data:image'
            if (Str::startsWith($data, 'data:image')) {
                // Pisahkan bagian "data:image/jpeg;base64," dari base64 data
                list($type, $data) = explode(';', $data);
                list(, $data) = explode(',', $data);
                $data = base64_decode($data);

                // Ekstensi file dari MIME type (e.g., image/jpeg -> jpeg)
                preg_match('/data:image\/(.*?);/', $type, $matches);
                $extension = isset($matches[1]) ? $matches[1] : 'png'; // Default ke png jika tidak ditemukan

                $filename = uniqid() . '.' . $extension;
                Storage::disk('public')->put('foto_profil/' . $filename, $data);
                $user->foto = $filename; // Simpan nama file baru ke database
            } else {
                // Handle jika data_url tidak dalam format yang diharapkan
                // Anda bisa log error atau memberi pesan tertentu
                // Untuk saat ini, kita biarkan saja jika format tidak valid
            }
        } elseif ($request->hasFile('foto')) {
            // Ini adalah fallback jika Anda ingin mendukung upload file langsung (misal dari browser lama)
            // Namun, dengan kode Blade di atas, 'foto' tidak akan dikirim sebagai file, melainkan via 'foto_hidden'
            // Jadi, bagian ini mungkin tidak akan pernah terpicu dengan implementasi Blade ini.
            // Anda bisa menghapusnya jika yakin hanya akan menggunakan Data URL.
            if ($user->foto && Storage::disk('public')->exists('foto_profil/' . $user->foto)) {
                Storage::disk('public')->delete('public/foto_profil/' . $user->foto);
            }
            $file = $request->file('foto');
            $filename = uniqid() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('public/foto_profil', $filename);
            $user->foto = $filename;
        } else {

        }
        // --- Akhir Logika Penanganan Foto ---


        $user->save(); // Simpan semua perubahan ke database

        return redirect()->back()->with('success', 'Profil berhasil diperbarui');
    }

    public function resetPassword(Request $request, $id)
    {
        // Opsional: Cek role admin/superadmin di controller jika middleware di route belum cukup
        // if (!auth()->user()->hasRole('admin') && !auth()->user()->hasRole('superadmin')) {
        //     abort(403, 'Unauthorized action.');
        // }

        try {
            // Temukan pegawai berdasarkan ID
            $pegawai = User::findOrFail($id);

            // Kata sandi default
            $defaultPassword = '123456';

            // Hash kata sandi default sebelum menyimpannya ke database
            $pegawai->password = Hash::make($defaultPassword);

            // --- INI BAGIAN PENTING YANG DITAMBAHKAN/DIUBAH ---
            // Set is_default_password menjadi TRUE (1) agar pop-up peringatan muncul saat login berikutnya
            $pegawai->is_default_password = true;
            // ----------------------------------------------------

            $pegawai->save();

            // Redirect kembali dengan pesan sukses
            return redirect()->back()->with('success', 'Password pegawai ' . $pegawai->name . ' berhasil direset ke default (123456) dan wajib diganti saat login berikutnya.');

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // Pegawai tidak ditemukan
            Log::error('Pegawai not found for reset password: ' . $id);
            return redirect()->back()->with('error', 'Pegawai tidak ditemukan.');
        } catch (\Exception $e) {
            // Tangani error lain jika terjadi
            Log::error('Error resetting password for user ID ' . $id . ': ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal mereset password. Terjadi kesalahan internal.');
        }
    }
}