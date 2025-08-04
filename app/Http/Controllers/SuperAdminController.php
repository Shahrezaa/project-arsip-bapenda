<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Berkas; // Import model Berkas
use Carbon\Carbon;
use App\Models\Kategori; // Import model Kategori
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;


class SuperAdminController extends Controller
{
    public function index()
    {
        // Metode ini mungkin tidak lagi digunakan jika /dashboard adalah titik masuk utama
        // Anda bisa mengarahkan ke beranda() atau membiarkannya jika ada rute lain yang memanggilnya
        return view('layouts.dashboard');
    }

    public function superAdmin()
    {
        // Metode ini juga bisa dihapus atau digabungkan ke beranda() jika tidak ada perbedaan tampilan
        return view('layouts.dashboard');
    }

    public function admin()
    {
        // Metode ini juga bisa dihapus atau digabungkan ke beranda() jika tidak ada perbedaan tampilan
        return view('layouts.dashboard');
    }

    public function pegawai()
    {
        // Metode ini juga bisa dihapus atau digabungkan ke beranda() jika tidak ada perbedaan tampilan
        return view('layouts.dashboard');
    }

    // Ini adalah metode yang akan menangani tampilan dashboard utama Anda (untuk /dashboard)
    public function beranda()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        

        // Inisialisasi semua variabel statistik dengan nilai default
        $totalDokumen = 0;
        $totalPegawai = 0;
        $totalPegawaiLengkap = 0;
        $totalPegawaiBelumLengkap = 0;
        $totalAdmin = 0;

        $dokumenTerbaru = collect(); // Untuk tabel 5 dokumen terbaru

        // Data untuk Chart (inisialisasi kosong)
        $chartLabels = [];
        $chartData = [];
        $pieChartLabels = [];
        $pieChartData = [];

            // Tambahan khusus untuk pegawai
    $count_berkas = 0;
    $total_kategori = 0;
    $isProfilLengkap = false;
    $lastLogin = null;
    $namaBerkas = null;


        // Logika pengambilan data statistik hanya untuk Super Admin dan Admin
        if ($user->role === 'superAdmin' || $user->role === 'admin') {
            // Statistik Dokumen
            $totalDokumen = Berkas::count();

            // Statistik Pengguna (Pegawai)
            $totalPegawai = User::where('role', 'pegawai')->count();
            $totalPegawaiLengkap = User::where('role', 'pegawai')
                                        ->where('lengkap_berkas', true)
                                        ->count();
            $totalPegawaiBelumLengkap = User::where('role', 'pegawai')
                                            ->where('lengkap_berkas', false)
                                            ->count();

            // Statistik Admin (Hanya untuk Super Admin)
            if ($user->role === 'superAdmin') {
                $totalAdmin = User::where('role', 'admin')->count();
            }

            // Mengambil 5 Dokumen Terbaru
            $dokumenTerbaru = Berkas::latest()->take(7)->with(['user', 'kategori'])->get();

            // --- Data untuk Chart Area (Tren Unggahan Dokumen per Bulan) ---
            $uploadsPerMonth = Berkas::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, count(*) as total')
                                    ->where('created_at', '>=', now()->subMonths(6))
                                    ->groupBy('month')
                                    ->orderBy('month')
                                    ->get();

            foreach ($uploadsPerMonth as $data) {
                $chartLabels[] = date('M Y', strtotime($data->month));
                $chartData[] = $data->total;
            }

            // --- Data untuk Chart Pie (Distribusi Dokumen per Kategori) ---
            $documentsByCategory = Berkas::selectRaw('kategori_id, count(*) as total')
                                        ->with('kategori')
                                        ->groupBy('kategori_id')
                                        ->get();

            foreach ($documentsByCategory as $data) {
                // Pastikan 'kategori' relasi ada dan memiliki kolom 'nama'
                $pieChartLabels[] = $data->kategori->nama ?? 'Tidak Diketahui';
                $pieChartData[] = $data->total;
            }

        }
        // Logika pengambilan data khusus untuk role 'pegawai'
        else if ($user->role === 'pegawai') {
            $totalDokumen = Berkas::where('user_id', $user->id)->count();
            $dokumenTerbaru = Berkas::where('user_id', $user->id)->latest()->take(5)->with(['user', 'kategori'])->get();
            // Variabel statistik lainnya akan tetap 0 atau kosong untuk pegawai, sesuai inisialisasi awal

                    // Tambahan data khusus pegawai
        $count_berkas = $totalDokumen;
        $total_kategori = Berkas::select('kategori_slug')
        ->where('user_id', $user->id)
        ->distinct()
        ->count();
        $isProfilLengkap = $user->email && $user->no_hp && $user->jabatan && $user->alamat && $user->foto ? true : false;
        $lastLogin = $user->last_login_at ?? $user->updated_at;
        $lastBerkas = Berkas::where('user_id', $user->id)->latest()->first();
        $namaBerkas = $lastBerkas ? $lastBerkas->original_filename : 'Belum ada unggahan';

        }

        // Mengirim semua data yang sudah dihitung ke view 'layouts.beranda'
if ($user->role === 'pegawai') {
    return view('layouts.beranda', compact(
        'totalDokumen',
        'dokumenTerbaru',
        'chartLabels',
        'chartData',
        'pieChartLabels',
        'pieChartData',
        'count_berkas',
        'total_kategori',
        'isProfilLengkap',
        'lastLogin',
        'namaBerkas'
    ));
} else {
    return view('layouts.beranda', compact(
        'totalDokumen',
        'totalPegawai',
        'totalPegawaiLengkap',
        'totalPegawaiBelumLengkap',
        'totalAdmin',
        'dokumenTerbaru',
        'chartLabels',
        'chartData',
        'pieChartLabels',
        'pieChartData'
    ));
}

    }

    // ✅ Form untuk tambah pegawai
    public function formTambahPegawai()
    {
        return view('layouts.tambahpegawai');
    }

    // ✅ Proses simpan data pegawai baru
    public function simpanPegawai(Request $request)
    {
        /** @var \Illuminate\Http\Request $request */
        $request->validate([
            'name' => 'required|string|max:100',
            'nip' => 'required|string|unique:users,nip',
            // Password tidak lagi divalidasi karena akan diatur default
            // 'password' => 'required|string|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'nip' => $request->nip,
            'username' => $request->nip, // Username diatur dari NIP
            'password' => Hash::make('123456'), // Password default
            'role' => 'pegawai',
            'email' => null, // Email diatur null secara default
            'lengkap_berkas' => false,
            'is_default_password' => true,
        ]);

        return redirect()->route('profil.pegawai')->with('success', 'Pegawai berhasil ditambahkan.');
    }

    public function profilPegawai(Request $request)
    {
        /** @var \Illuminate\Http\Request $request */
        $status = $request->input('status');
        $bidang = $request->input('bidang');
        $search = $request->input('search');

        $query = User::where('role', 'pegawai');

        // Filter Kelengkapan Berkas
        if ($status === 'lengkap') {
            $query->where('lengkap_berkas', true);
        } elseif ($status === 'belum') {
            $query->where('lengkap_berkas', false);
        }

        // Filter Bidang
        if ($bidang) {
            $query->where('bidang', $bidang);
        }

        // Pencarian Nama atau NIP
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('nip', 'like', '%' . $search . '%');
            });
        }

        // Ambil daftar bidang unik untuk dropdown filter
        // Gabungkan hardcoded dengan yang dari DB jika ada
        $bidangs = [
            'Sekretariat',
            'Pajak Daerah 1',
            'Pajak Daerah 2',
            'Pengendalian Pajak Daerah (Daljak)',
            'P3D',
            'UPT 1',
            'UPT 2',
            'UPT 3',
            'UPT 4',
            'UPT 5',
        ];
        // Ambil bidang unik dari database yang mungkin tidak ada di daftar hardcoded
        $dbBidangs = User::distinct()->whereNotNull('bidang')->pluck('bidang')->toArray();
        $bidangs = array_unique(array_merge($bidangs, $dbBidangs));
        sort($bidangs); // Urutkan secara alfabetis


        // Gunakan paginasi standar Laravel yang lebih efisien
        // Urutkan berdasarkan bidang, lalu nama
        $pegawaiPerBidang = $query->orderBy('bidang')
                                  ->orderBy('name')
                                  ->get(); // Menampilkan 12 pegawai per halaman


        return view('pegawai.profilpegawai', compact('pegawaiPerBidang', 'status', 'bidangs', 'search'));
    }

    public function formTambahAdmin()
    {
        return view('layouts.tambahadmin');
    }

    // Simpan admin baru
    public function simpanAdmin(Request $request)
    {
        /** @var \Illuminate\Http\Request $request */
        $request->validate([
            'username' => 'required|string|unique:users,name',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name' => $request->username,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => 'admin',
            'lengkap_berkas' => false, // Asumsi admin baru tidak memiliki berkas lengkap secara default
        ]);

        return redirect()->route('kelola.admin')->with('success', 'Admin berhasil ditambahkan.');
    }


    public function formTambahSuperAdmin()
    {
        return view('superadmin.tambahsuperadmin');
    }

    public function simpanSuperAdmin(Request $request)
    {
        /** @var \Illuminate\Http\Request $request */
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'superAdmin',
        ]);

        return redirect()->route('dashboard.superAdmin')->with('success', 'Super Admin berhasil ditambahkan.');
    }

    public function kelolaAdmin()
    {
        $admins = User::where('role', 'admin')->get();
        return view('superadmin.kelolaadmin', compact('admins'));
    }

    public function editAdmin($id)
    {
        $admin = User::findOrFail($id);
        return view('superadmin.editadmin', compact('admin'));
    }

    public function updateAdmin(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'password' => 'nullable|min:6|confirmed',
        ]);

        $admin = User::findOrFail($id);
        $admin->name = $request->name;

        if ($request->filled('password')) {
            $admin->password = Hash::make($request->password);
        }

        $admin->save();

        return redirect()->route('kelola.admin')->with('success', 'Admin berhasil diperbarui.');
    }

    public function hapusAdmin($id)
    {
        $admin = User::findOrFail($id);
        $admin->delete();

        return redirect()->route('kelola.admin')->with('success', 'Admin berhasil dihapus.');
    }

    public function daftarAdmin()
    {
        $admins = User::where('role', 'admin')->get();
        return view('superadmin.kelolaadmin', compact('admins'));
    }

    public function profilSaya() {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        return view('pegawai.profil', compact('user'));
    }

    public function updateFoto(Request $request)
    {
        /** @var \Illuminate\Http\Request $request */
        $request->validate([
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->foto && Storage::exists('public/foto_profil/' . $user->foto)) {
            Storage::delete('public/foto_profil/' . $user->foto);
        }

        $file = $request->file('foto');
        $namaFile = uniqid() . '.' . $file->getClientOriginalExtension();
        $file->storeAs('public/foto_profil', $namaFile);

        $user->foto = $namaFile;
        $user->save();

        return back()->with('success', 'Foto berhasil diperbarui');
    }

        public function showChangePasswordFormSuperAdmin()
    {
        return view('superadmin.superadmin_change_password'); // Nama file blade yang Anda buat
    }

    /**
     * Memproses perubahan password untuk Super Admin.
     */
    public function updatePasswordSuperAdmin(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Validasi input
        $request->validate([
            'current_password' => ['required', function ($attribute, $value, $fail) use ($user) {
                if (!Hash::check($value, $user->password)) {
                    $fail('Password lama tidak cocok.');
                }
            }],
            'new_password' => 'required|string|min:8|max:18|confirmed',
        ], [
            'current_password.required' => 'Password lama wajib diisi.',
            'new_password.required' => 'Password baru wajib diisi.',
            'new_password.min' => 'Password baru minimal 8 karakter.',
            'new_password.max' => 'Password baru maksimal 18 karakter.',
            'new_password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        // Update password
        $user->password = Hash::make($request->new_password);
        // Jika Anda punya kolom is_default_password di tabel users dan ingin mengaturnya menjadi false setelah admin mengganti passwordnya sendiri
        if (property_exists($user, 'is_default_password')) {
             $user->is_default_password = false;
        }
        $user->save();

        // Log::info('Super Admin ' . $user->name . ' successfully changed password.');

        return redirect()->back()->with('success', 'Password Anda berhasil diubah!');
    }
}
