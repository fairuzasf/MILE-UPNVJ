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
    // Menampilkan daftar pengajuan izin & form upload
    public function index()
    {
        $pengajuans = PengajuanIzin::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('izin.index', compact('pengajuans'));
    }

    // Proses upload & scan otomatis file PDF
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
            // Hapus file yang sudah terlanjur tersimpan
            if (Storage::disk('local')->exists($path)) {
                Storage::disk('local')->delete($path);
            }

            // Catat detail teknis di log server saja, jangan tampilkan ke pengguna
                Log::error('Gagal memindai file PDF pengajuan izin', [
                    'user_id' => Auth::id(),
                    'error'   => $e->getMessage(),
                ]);

                return back()
                ->withInput()
                ->withErrors(['file_pdf' => 'File PDF tidak dapat diproses. Pastikan file tidak rusak, tidak dikunci kata sandi, dan berformat PDF valid.']);
        }

       // 3. Analisis kelayakan isi dokumen
        $hasilScan = $this->analisisDokumenPdf($extractedText, $request->jenis_izin);

       // 4. Simpan ke database
        PengajuanIzin::create([
            'user_id'              => Auth::id(),
            'judul_kegiatan'       => $request->judul_kegiatan,
            'jenis_izin'           => $request->jenis_izin,
            'tanggal_kegiatan'     => $request->tanggal_kegiatan,
            'file_pdf'             => $path,
            'hasil_ekstraksi_teks' => $extractedText,
            'skor_kelayakan'       => $hasilScan['skor'],
            'status'               => $hasilScan['status'],
            'catatan_scan'         => $hasilScan['catatan'],
        ]);

        return redirect()->route('izin.index')->with('success', 'Dokumen berhasil diunggah dan dipindai otomatis oleh sistem.');
    }

    // Poin 3: Rute unduh / pratinjau PDF dari disk local yang dijaga otorisasi
    public function download(PengajuanIzin $izin)
    {
        if ($izin->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses untuk melihat dokumen ini.');
        }

        if (!$izin->file_pdf || !Storage::disk('local')->exists($izin->file_pdf)) {
            abort(404, 'File dokumen tidak ditemukan.');
        }

        return Storage::disk('local')->response($izin->file_pdf);
    }

    // Hapus riwayat pengajuan yang ditolak / gagal
    public function destroy(PengajuanIzin $izin)
    {
        // Pastikan hanya pemilik pengajuan yang bisa menghapus
        if ($izin->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus data ini.');
        }

        // Cegah penghapusan jika status sudah disetujui
        if ($izin->status === 'disetujui') {
            return back()->withErrors(['hapus' => 'Pengajuan yang sudah disetujui tidak dapat dihapus.']);
        }

        // Hapus file fisik PDF dari folder storage/app/public/surat_izin
        if ($izin->file_pdf && Storage::disk('public')->exists($izin->file_pdf)) {
            Storage::disk('public')->delete($izin->file_pdf);
        }

        // Hapus data dari database
        $izin->delete();

        return redirect()->route('izin.index')->with('success', 'Riwayat pengajuan izin yang ditolak berhasil dihapus.');
    }

    /**
     * Fungsi pemindai kriteria persetujuan dokumen PDF
     */
    private function analisisDokumenPdf(string $text, string $jenisIzin): array
    {
        $cleanText = strtolower(preg_replace('/\s+/', ' ', $text));

        if (strlen(trim($cleanText)) < 20) {
            return [
                'skor'    => 0,
                'status'  => 'ditolak',
                'catatan' => 'Ditolak otomatis: File PDF berupa gambar/scan mati yang tidak memiliki teks terbaca. Unggah PDF asli hasil ekspor Word/Docs.',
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

        // Penentuan Keputusan Akhir (Minimal skor 70 untuk disetujui otomatis)
        if ($skor >= 70) {
            return [
                'skor'    => $skor,
                'status'  => 'disetujui',
                'catatan' => empty($catatan)
                    ? 'Dokumen valid: Seluruh syarat administrasi terpenuhi.'
                    : 'Disetujui dengan catatan: ' . implode(' ', $catatan),
            ];
        }

        return [
            'skor'    => $skor,
            'status'  => 'ditolak',
            'catatan' => 'Pengajuan ditolak sistem: ' . implode(' ', $catatan),
        ];
    }
}