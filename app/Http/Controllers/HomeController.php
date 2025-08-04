<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Berkas; // Pastikan ini adalah model yang benar untuk dokumen Anda
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $user = Auth::user();

        // Inisialisasi semua variabel statistik dengan nilai default
        // Variabel-variabel ini akan diisi berdasarkan role user
        $totalDokumen = 0;
        $dokumenTerbaru7Hari = 0; // Ini akan digunakan untuk 'Total Pegawai' di Blade
        $totalPengguna = 0;       // Ini akan digunakan untuk 'Total Pegawai yang sudah Melengkapi Berkas' di Blade
        $dokumenDraft = 0;        // Ini akan digunakan untuk 'Total Pegawai yang Belum Melengkapi Berkas' di Blade
        $totalAdmin = 0;          // Ini adalah Total Admin (khusus superAdmin)

        $dokumenTerbaru = collect(); // Untuk tabel 5 dokumen terbaru


        // Data untuk Chart (inisialisasi kosong)
        $chartLabels = [];
        $chartData = [];
        $pieChartLabels = [];
        $pieChartData = [];


        // Logika pengambilan data statistik hanya untuk Super Admin dan Admin
        if ($user->role === 'superAdmin' || $user->role === 'admin') {
            // Statistik Dokumen
            $totalDokumen = Berkas::count();

            // Statistik Pengguna (Pegawai)
            // Variabel $dokumenTerbaru7Hari di Blade digunakan untuk menampilkan "Total Pegawai"
            $dokumenTerbaru7Hari = User::where('role', 'pegawai')->count();

            // Variabel $totalPengguna di Blade digunakan untuk menampilkan "Total Pegawai yang sudah Melengkapi Berkas"
            $totalPengguna = User::where('role', 'pegawai')
                                        ->where('lengkap_berkas', true)
                                        ->count();

            // Variabel $dokumenDraft di Blade digunakan untuk menampilkan "Total Pegawai yang Belum Melengkapi Berkas"
            $dokumenDraft = User::where('role', 'pegawai')
                                            ->where('lengkap_berkas', false)
                                            ->count();

            // Statistik Admin (Hanya untuk Super Admin)
            if ($user->role === 'superAdmin') {
                $totalAdmin = User::where('role', 'admin')->count();
            }

            // Mengambil 5 Dokumen Terbaru (untuk tabel di bawah)
            $dokumenTerbaru = Berkas::latest()->take(5)->with(['user', 'kategori'])->get();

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
                $pieChartLabels[] = $data->kategori->nama ?? 'Tidak Diketahui';
                $pieChartData[] = $data->total;
            }

        }
        // Logika pengambilan data khusus untuk role 'pegawai'
        else if ($user->role === 'pegawai') {
            $totalDokumen = Berkas::where('user_id', $user->id)->count();
            $dokumenTerbaru = Berkas::where('user_id', $user->id)->latest()->take(5)->with(['user', 'kategori'])->get();
            // Variabel statistik lainnya akan tetap 0 atau kosong untuk pegawai, sesuai inisialisasi awal
        }

        // Mengirim semua data yang sudah dihitung ke view 'beranda'
        return view('dashboard', compact(
            'totalDokumen',
            'dokumenTerbaru7Hari', // Ini akan menjadi 'Total Pegawai' di Blade
            'totalPengguna',       // Ini akan menjadi 'Total Pegawai yang sudah Melengkapi Berkas' di Blade
            'dokumenDraft',        // Ini akan menjadi 'Total Pegawai yang Belum Melengkapi Berkas' di Blade
            'totalAdmin',          // Ini adalah Total Admin (hanya diisi jika superAdmin)
            'dokumenTerbaru',
            'chartLabels',
            'chartData',
            'pieChartLabels',
            'pieChartData'
        ));
    }
}