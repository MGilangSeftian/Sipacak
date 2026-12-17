<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Kegiatan, Penugasan, ProgressHonorFoto};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/** Monitoring progress petugas untuk sub kegiatan berjenis HONOR (admin hanya melihat). */
class HonorMonitoringController extends Controller
{
    public function index(Request $request, Kegiatan $kegiatan)
    {
        $subKegiatan = $kegiatan->subKegiatan()->with('pengaturanHonor')->findOrFail($request->query('sub_kegiatan_id'));
        abort_unless($subKegiatan->jenis_pengaturan === 'honor', 404, 'Monitoring ini khusus sub kegiatan berjenis honor.');

        $honor = $subKegiatan->pengaturanHonor;

        $assignments = Penugasan::where('kegiatan_id', $kegiatan->id)
            ->where('sub_kegiatan_id', $subKegiatan->id)
            ->with(['petugas.user', 'kecamatan'])
            ->withCount('progressHonor')
            ->withSum('progressHonor as total_jumlah', 'jumlah')
            ->withSum('progressHonor as total_nominal', 'nominal')
            ->withMax('progressHonor as laporan_terakhir', 'tanggal')
            ->get()
            ->sortBy(fn ($p) => mb_strtolower($p->petugas->nama_lengkap))
            ->values();

        $ringkasan = [
            'petugas' => $assignments->count(),
            'sudah_lapor' => $assignments->where('progress_honor_count', '>', 0)->count(),
            'laporan' => (int) $assignments->sum('progress_honor_count'),
            'jumlah' => (int) $assignments->sum('total_jumlah'),
            'target' => (int) $assignments->sum('volume'),
            'nominal' => (float) $assignments->sum('total_nominal'),
        ];

        return view('admin.monitoring-honor.index', compact('kegiatan', 'subKegiatan', 'honor', 'assignments', 'ringkasan'));
    }

    public function show(Kegiatan $kegiatan, Penugasan $penugasan)
    {
        $penugasan->load(['petugas.user', 'kecamatan', 'subKegiatan.pengaturanHonor']);
        abort_unless((int) $penugasan->kegiatan_id === (int) $kegiatan->id && $penugasan->isHonor(), 404);

        $honor = $penugasan->subKegiatan->pengaturanHonor;
        $riwayat = $penugasan->progressHonor()->with('foto')->orderByDesc('tanggal')->paginate(10);

        $tercapai = (int) $penugasan->progressHonor()->sum('jumlah');
        $nominal = (float) $penugasan->progressHonor()->sum('nominal');
        $target = (int) $penugasan->volume;
        $persen = $target > 0 ? min(100, round($tercapai / $target * 100)) : null;

        return view('admin.monitoring-honor.show', compact('kegiatan', 'penugasan', 'honor', 'riwayat', 'tercapai', 'nominal', 'target', 'persen'));
    }

    public function foto(Kegiatan $kegiatan, ProgressHonorFoto $foto)
    {
        $foto->load('progressHonor.penugasan');
        abort_unless((int) $foto->progressHonor->penugasan->kegiatan_id === (int) $kegiatan->id, 404);
        abort_unless(Storage::disk('local')->exists($foto->file_path), 404);

        return Storage::disk('local')->response($foto->file_path, $foto->nama_file, [
            'Content-Type' => $foto->mime_type,
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }
}