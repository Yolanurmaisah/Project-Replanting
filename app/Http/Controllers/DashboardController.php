<?php

namespace App\Http\Controllers;

use App\Models\Kebun;
use App\Models\Panduan;
use App\Models\Pengaturan;
use App\Models\Petani;
use App\Models\Tahapan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            $kebun = Kebun::with(['petani', 'tahapan'])->get();

            $perStatus = ['normal' => 0, 'mendekati' => 0, 'siap' => 0];
            foreach ($kebun as $k) {
                $perStatus[$k->status_umur]++;
            }

            $siap = $kebun->filter(fn ($k) => $k->status_umur === 'siap')->sortByDesc('umur');
            $jumlahPetani = Petani::count();

            $batas = [
                'mendekati' => (int) Pengaturan::ambil('batas_mendekati', 22),
                'siap' => (int) Pengaturan::ambil('batas_siap', 25),
            ];
            $rentang = $this->rentangUmur($kebun, $batas);

            return view('admin.dashboard', compact('kebun', 'perStatus', 'siap', 'jumlahPetani', 'batas', 'rentang'));
        }

        $kebun = $user->petani
            ? $user->petani->kebun()
                ->with([
                    'tahapan',
                    'riwayat' => fn ($q) => $q->with('tahapan')->orderByDesc('tanggal')->orderByDesc('id'),
                ])
                ->get()
            : collect();

        // Kebun yang paling perlu perhatian: siap > mendekati > normal, lalu yang paling tua
        $urut = ['siap' => 0, 'mendekati' => 1, 'normal' => 2];
        $kebunUtama = $kebun
            ->sort(fn ($a, $b) => [$urut[$a->status_umur], -$a->umur] <=> [$urut[$b->status_umur], -$b->umur])
            ->first();

        $daftarTahap = Tahapan::with('panduan')->orderBy('urutan')->get();
        $notifikasi = $user->notifikasi()->latest()->take(10)->get();
        $belumDibaca = $user->notifikasi()->where('sudah_dibaca', false)->count();
        $admins = User::where('role', 'admin')->orderBy('name')->get();

        $panduanTips = $kebunUtama
            ? ($daftarTahap->firstWhere('id', $kebunUtama->tahapan_id)?->panduan ?? collect())->take(2)
            : collect();

        $rujukan = $daftarTahap->flatMap(fn ($t) => $t->panduan)
            ->filter(fn ($p) => $p->tautan)
            ->unique('tautan')
            ->values();

        $slideFoto = $this->fotoSlideshow($kebun);

        return view('petani.dashboard', compact(
            'kebun', 'kebunUtama', 'daftarTahap', 'notifikasi', 'belumDibaca',
            'admins', 'panduanTips', 'rujukan', 'slideFoto'
        ));
    }

    /**
     * Foto untuk slideshow: 1) semua gambar di public/assets-admin/img/slideshow,
     * 2) jika folder itu kosong, foto dokumentasi dari riwayat tahap kebun petani.
     */
    private function fotoSlideshow($kebun): array
    {
        $urls = [];
        $dir = public_path('assets-admin/img/slideshow');

        if (is_dir($dir)) {
            $files = array_values(array_filter(scandir($dir) ?: [], fn ($f) => preg_match('/\.(jpe?g|png|webp)$/i', $f)));
            sort($files);
            foreach ($files as $f) {
                $urls[] = asset('assets-admin/img/slideshow/'.rawurlencode($f));
            }
        }

        if (! $urls) {
            foreach ($kebun as $k) {
                foreach ($k->riwayat as $r) {
                    if ($r->foto) {
                        $urls[] = asset('storage/'.$r->foto);
                    }
                }
            }
            $urls = array_values(array_unique($urls));
        }

        return array_slice($urls, 0, 8);
    }

    /** Kelompokkan kebun berdasarkan umur; batas atas mengikuti menu Pengaturan. */
    private function rentangUmur($kebun, array $batas): array
    {
        $m = $batas['mendekati'];
        $s = $batas['siap'];

        $daftar = [
            ['label' => '0–3 th (TBM)', 'min' => 0, 'max' => 3],
            ['label' => '4–10 th', 'min' => 4, 'max' => 10],
            ['label' => '11–'.($m - 1).' th', 'min' => 11, 'max' => $m - 1],
            ['label' => $m.'–'.($s - 1).' th', 'min' => $m, 'max' => $s - 1],
            ['label' => $s.'+ th', 'min' => $s, 'max' => PHP_INT_MAX],
        ];

        $labels = [];
        $data = [];
        foreach ($daftar as $r) {
            $labels[] = $r['label'];
            $data[] = $kebun->filter(fn ($k) => $k->umur >= $r['min'] && $k->umur <= $r['max'])->count();
        }

        return ['labels' => $labels, 'data' => $data];
    }
}
