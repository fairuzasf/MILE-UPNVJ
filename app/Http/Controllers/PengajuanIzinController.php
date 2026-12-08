<?php

namespace App\Http\Controllers;

use App\Models\PengajuanIzin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Smalot\PdfParser\Parser;

class PengajuanIzinController extends Controller
{
    // Menampilkan daftar pengajuan izin (Admin melihat semua data & pengunggah, Mahasiswa melihat miliknya)
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            $pengajuans = PengajuanIzin::with(['user', 'approver'])
                ->latest()
                ->paginate(10);
        } else {
            $pengajuans = PengajuanIzin::with('approver')
                ->where('user_id', $user->id)
                ->latest()
                ->paginate(10);
        }

        return view('izin.index', compact('pengajuans'));
    }

    // Proses upload & scan otomatis file PDF (Status awal selalu 'menunggu' verifikasi Admin)
    public function store(Request $request)
    {
        $request->validate([
            'judul_kegiatan'   => 'required|string|max:255',
            'jenis_izin'       => 'required|in:wawancara,observasi_lapangan',
            'tanggal_kegiatan' => 'required|date',
            'file_pdf'         => 'required|mimes:pdf|max:5120', // Maksimal 5MB
        ]);

        // 1. Simpan file PDF ke disk 'local' (privat, tidak dapat diakses langsung lewat URL publik)
        $file = $request->file('file_pdf');
        $path = $file->store('surat_izin', 'local');
        $fullPath = Storage::disk('local')->path($path);

        // 2. Scan / Ekstrak teks dari PDF; hapus file & tampilkan pesan aman jika gagal
        try {
            $parser = new Parser();
            $pdf = $parser->parseFile($fullPath);
            $extractedText = $pdf->getText();
        } catch (\Throwable $e) {
            if (Storage::disk('local')->exists($path)) {
                Storage::disk('local')->delete($path);
            }

            Log::error('Gagal memindai file PDF pengajuan izin', [
                'user_id' => Auth::id(),
                'error'   => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->withErrors(['file_pdf' => 'File PDF tidak dapat diproses. Pastikan file tidak rusak, tidak dikunci kata sandi, dan berformat PDF valid.']);
        }

        // 3. Analisis kelayakan isi dokumen sebagai rekomendasi untuk Admin
        $hasilScan = $this->analisisDokumenPdf($extractedText, $request->jenis_izin);

        // 4. Simpan ke database dengan status awal 'menunggu'
        PengajuanIzin::create([
            'user_id'              => Auth::id(),
            'judul_kegiatan'       => $request->judul_kegiatan,
            'jenis_izin'           => $request->jenis_izin,
            'tanggal_kegiatan'     => $request->tanggal_kegiatan,
            'file_pdf'             => $path,
            'hasil_ekstraksi_teks' => $extractedText,
            'skor_kelayakan'       => $hasilScan['skor'],
            'status'               => 'menunggu',
            'catatan_scan'         => $hasilScan['catatan'],
        ]);

        return redirect()->route('izin.index')
            ->with('success', 'Dokumen berhasil diunggah, dipindai sistem, dan sedang menunggu persetujuan Admin.');
    }

    // Rute unduh / pratinjau PDF dari disk local yang dijaga otorisasi (Pemilik atau Admin)
    public function download(PengajuanIzin $izin)
    {
        if ($izin->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403, 'Anda tidak memiliki akses untuk melihat dokumen ini.');
        }

        if (!$izin->file_pdf || !Storage::disk('local')->exists($izin->file_pdf)) {
            abort(404, 'File dokumen tidak ditemukan.');
        }

        return Storage::disk('local')->response($izin->file_pdf);
    }

    // Verifikasi persetujuan / penolakan pengajuan izin oleh Admin
    public function verifikasi(Request $request, PengajuanIzin $izin)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Hanya Admin yang memiliki akses untuk memverifikasi pengajuan ini.');
        }

        $request->validate([
            'status'        => 'required|in:disetujui,ditolak',
            'catatan_admin' => 'nullable|string|max:500',
        ]);

        $izin->update([
            'status'        => $request->status,
            'approved_by'   => Auth::id(),
            'catatan_admin' => $request->catatan_admin,
        ]);

        $pesan = $request->status === 'disetujui'
            ? 'Pengajuan izin berhasil disetujui.'
            : 'Pengajuan izin telah ditolak.';

        return redirect()->route('izin.index')->with('success', $pesan);
    }

    // Hapus riwayat pengajuan
    public function destroy(PengajuanIzin $izin)
    {
        // Pastikan hanya pemilik pengajuan atau Admin yang bisa menghapus
        if ($izin->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus data ini.');
        }

        // Cegah mahasiswa menghapus jika status sudah disetujui
        if ($izin->status === 'disetujui' && !Auth::user()->isAdmin()) {
            return back()->withErrors(['hapus' => 'Pengajuan yang sudah disetujui tidak dapat dihapus.']);
        }

        // Hapus file fisik PDF dari disk 'local'
        if ($izin->file_pdf && Storage::disk('local')->exists($izin->file_pdf)) {
            Storage::disk('local')->delete($izin->file_pdf);
        }

        $izin->delete();

        return redirect()->route('izin.index')->with('success', 'Riwayat pengajuan izin berhasil dihapus.');
    }

    /**
     * Fungsi pemindai kriteria kelayakan dokumen PDF (bahan pertimbangan Admin)
     */
    private function analisisDokumenPdf(string $text, string $jenisIzin): array
    {
        $cleanText = strtolower(preg_replace('/\s+/', ' ', $text));

        if (strlen(trim($cleanText)) < 20) {
            return [
                'skor'    => 0,
                'catatan' => 'Peringatan Auto-Scan: File PDF berupa gambar/scan mati tanpa teks terbaca.',
            ];
        }

        $skor = 0;
        $catatan = [];

        // Kriteria 1: Identitas Institusi / Kampus (Bobot 35%)
        if (str_contains($cleanText, 'upnvj') || str_contains($cleanText, 'veteran jakarta')) {
            $skor += 35;
        } else {
            $catatan[] = 'Identitas instansi UPNVJ tidak ditemukan dalam surat.';
        }

        // Kriteria 2: Kesesuaian Jenis Kegiatan (Bobot 35%)
        $kataKunciKegiatan = $jenisIzin === 'wawancara'
            ? ['wawancara', 'narasumber', 'interview']
            : ['lapangan', 'observasi', 'survei', 'penelitian'];

        $cocokKegiatan = false;
        foreach ($kataKunciKegiatan as $kata) {
            if (str_contains($cleanText, $kata)) {
                $cocokKegiatan = true;
                break;
            }
        }

        if ($cocokKegiatan) {
            $skor += 35;
        } else {
            $catatan[] = 'Kata kunci tujuan (' . implode('/', $kataKunciKegiatan) . ') tidak sesuai dengan jenis izin yang dipilih.';
        }

        // Kriteria 3: Validasi Pengesahan / Tanda Tangan Pejabat/Dosen (Bobot 30%)
        $kataKunciSah = ['mengetahui', 'koordinator', 'dosen', 'dekan', 'nip', 'nidn', 'surat pengantar'];
        $cocokSah = false;
        foreach ($kataKunciSah as $kata) {
            if (str_contains($cleanText, $kata)) {
                $cocokSah = true;
                break;
            }
        }

        if ($cocokSah) {
            $skor += 30;
        } else {
            $catatan[] = 'Keterangan pengesahan (Mengetahui/Dosen/Koordinator/NIP) tidak terdeteksi.';
        }

        if ($skor >= 70) {
            return [
                'skor'    => $skor,
                'catatan' => empty($catatan)
                    ? 'Rekomendasi Auto-Scan: Seluruh syarat administrasi terpenuhi.'
                    : 'Rekomendasi Auto-Scan: Layak dengan catatan (' . implode(' ', $catatan) . ')',
            ];
        }

        return [
            'skor'    => $skor,
            'catatan' => 'Rekomendasi Auto-Scan (Kurang Lengkap): ' . implode(' ', $catatan),
        ];
    }
}