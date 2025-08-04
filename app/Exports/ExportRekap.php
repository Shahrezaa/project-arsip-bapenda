<?php

namespace App\Exports;

use App\Models\User;
use App\Models\Berkas;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ExportRekap implements FromCollection, WithHeadings, WithMapping
{
    protected $request;
    protected $allDefinedCategories = [ // Daftar semua kategori yang harus selalu muncul di Excel
        'sk-pangkat' => 'SK Pangkat',
        'sk-jabatan' => 'SK Jabatan',
        'sk-kenaikan-gaji-berkala' => 'SK Kenaikan Gaji Berkala',
        'ktp' => 'KTP',
        'ijazah' => 'Ijazah',
        'npwp' => 'NPWP',
        'buku-tabungan' => 'Buku Tabungan',
        // 'lain-lain' => 'Lain-lain',
    ];
    protected $kategoriList; // Akan berisi slug dari $allDefinedCategories
    protected $kategoriCountMap = [];

    public function __construct(Request $request)
    {
        $this->request = $request;

        // $kategoriList akan selalu berisi semua slug dari kategori yang didefinisikan.
        // Ini memastikan semua kolom kategori selalu muncul di Excel.
        $this->kategoriList = array_keys($this->allDefinedCategories);

        // Hitung maksimal jumlah file per kategori untuk heading dinamis.
        // Ini dihitung dari SEMUA berkas yang pernah diupload untuk kategori tersebut,
        // untuk memastikan lebar kolom di Excel konsisten dan mencakup semua kemungkinan duplikasi.
        foreach ($this->kategoriList as $kategoriSlug) {
            $this->kategoriCountMap[$kategoriSlug] = Berkas::where('kategori_slug', $kategoriSlug)
                ->selectRaw('COUNT(*) as total, user_id')
                ->groupBy('user_id')
                ->get()
                ->pluck('total')
                ->max() ?? 1; // Minimal 1 agar looping tidak error jika tidak ada data
        }
    }

    public function collection()
    {
        $query = User::where('role', 'pegawai');

        // Terapkan filter bidang jika ada di request
        if ($this->request->filled('bidang')) {
            $query->where('bidang', $this->request->bidang);
        }

        // --- MENGEMBALIKAN FUNGSI FILTER SEARCH DI SINI ---
        if ($this->request->filled('search')) {
            $searchTerm = strtolower($this->request->search);
            $query->where(function ($q) use ($searchTerm) {
                $q->whereRaw('LOWER(name) LIKE ?', ["%{$searchTerm}%"])
                  ->orWhereRaw('LOWER(nip) LIKE ?', ["%{$searchTerm}%"]);
            });
        }
        // ---------------------------------------------------

        // PENTING: Filter 'kategori' dari request TIDAK diterapkan di sini
        // karena Anda ingin semua kategori muncul untuk user yang difilter bidang dan search.

        // Ambil user beserta berkas-berkasnya untuk efisiensi di method map (eager loading)
        return $query->with('berkas')->get();
    }

    public function headings(): array
    {
        $headings = ['Nama Pegawai', 'NIP', 'Bidang', 'Status Kelengkapan Berkas'];

        // Tambahkan heading untuk setiap kategori yang didefinisikan dalam $allDefinedCategories
        foreach ($this->kategoriList as $kategoriSlug) {
            $count = $this->kategoriCountMap[$kategoriSlug] ?? 1;
            for ($i = 1; $i <= $count; $i++) {
                $title = $this->allDefinedCategories[$kategoriSlug];
                $headings[] = $title . ($count > 1 ? " ({$i})" : '');
            }
        }

        return $headings;
    }

    public function map($user): array
    {
        $row = [
            $user->name,
            $user->nip,
            $user->bidang,
        ];

        // Ambil berkas user yang sudah di-load dengan eager loading
        $userBerkasGrouped = $user->berkas->groupBy('kategori_slug');

        // Hitung kelengkapan kategori untuk user ini terhadap SEMUA kategori yang didefinisikan
        $kategoriTerpenuhiCount = 0;
        foreach ($this->kategoriList as $kategoriSlug) {
            if ($userBerkasGrouped->has($kategoriSlug) && $userBerkasGrouped[$kategoriSlug]->isNotEmpty()) {
                $kategoriTerpenuhiCount++;
            }
        }

        // Status "Lengkap" jika user memiliki berkas untuk SEMUA kategori yang didefinisikan
        $status = 'Belum Lengkap';
        if (count($this->kategoriList) > 0) {
            if ($kategoriTerpenuhiCount === count($this->kategoriList)) {
                $status = 'Lengkap';
            }
        } else {
            $status = 'N/A (Tidak ada kategori didefinisikan)';
        }
        
        $row[] = $status;

        // Tambahkan tanda ✅/❌ untuk setiap kategori
        foreach ($this->kategoriList as $kategoriSlug) {
            $filesInKategori = $userBerkasGrouped->get($kategoriSlug, collect());
            
            $jumlahFileUser = $filesInKategori->count();
            $maksFileUntukKategori = $this->kategoriCountMap[$kategoriSlug] ?? 1;

            for ($i = 0; $i < $maksFileUntukKategori; $i++) {
                $row[] = ($i < $jumlahFileUser) ? '✅' : '❌';
            }
        }

        return $row;
    }
}