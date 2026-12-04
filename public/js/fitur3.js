// Menjalankan skrip setelah seluruh elemen HTML pada halaman selesai dimuat
document.addEventListener('DOMContentLoaded', () => {
    // Mengambil elemen utama form dan kontrol input pada halaman detail dokumen
    const formRevisi = document.getElementById('form-revisi');
    const textareaBody = document.getElementById('body');
    const selectStatus = document.getElementById('status');
    const hintStatus = document.getElementById('status-hint');
    const btnSubmit = document.getElementById('btn-submit-revisi');

    // Batas maksimal panjang karakter catatan revisi sesuai aturan validasi server
    const MAX_CHARS = 1000;

    // 1. Menampilkan penghitung jumlah karakter secara langsung saat mengetik catatan revisi
    if (textareaBody) {
        // Membuat elemen teks informasi di bawah textarea catatan revisi
        const counterEl = document.createElement('p');
        counterEl.id = 'revisi-char-counter';
        counterEl.className = 'mt-1 text-xs text-gray-500 text-right';
        textareaBody.insertAdjacentElement('afterend', counterEl);

        // Memperbarui teks penghitung dan warna peringatan berdasarkan panjang teks saat ini
        const refreshCounter = () => {
            const length = textareaBody.value.length;
            counterEl.textContent = `${length} / ${MAX_CHARS} karakter`;

            // Menghapus kelas warna sebelumnya agar tidak saling menumpuk
            counterEl.classList.remove('revisi-counter-warn', 'revisi-counter-over');

            if (length > MAX_CHARS) {
                // Warna merah jika jumlah karakter sudah melebihi batas maksimal
                counterEl.classList.add('revisi-counter-over');
            } else if (length >= MAX_CHARS - 100) {
                // Warna peringatan kuning/oranye saat tersisa <= 100 karakter menuju batas maksimal
                counterEl.classList.add('revisi-counter-warn');
            }
        };

        // Menjalankan sekali saat awal muat agar jumlah karakter langsung tampil
        refreshCounter();

        // Memperbarui penghitung setiap kali isi textarea berubah
        textareaBody.addEventListener('input', refreshCounter);
    }

    // 2. Menampilkan penjelasan singkat sesuai pilihan status dokumen pada dropdown
    if (selectStatus && hintStatus) {
        // Daftar keterangan untuk tiap opsi status yang tersedia
        const statusDescriptions = {
            '': 'Status dokumen tidak akan diubah saat catatan revisi dikirim.',
            'dikirim': 'Status akan diatur menjadi Dikirim.',
            'direvisi': 'Status akan diatur menjadi Direvisi (menandakan perlu perbaikan dari mahasiswa).',
            'disetujui': 'Status akan diatur menjadi Disetujui (dokumen dinyatakan diterima).'
        };

        // Mengubah teks bantuan sesuai status yang sedang dipilih pengguna
        const refreshStatusHint = () => {
            hintStatus.textContent = statusDescriptions[selectStatus.value] ?? '';
        };

        // Menampilkan teks bantuan awal saat halaman dibuka
        refreshStatusHint();

        // Memperbarui teks bantuan setiap kali pilihan status diubah
        selectStatus.addEventListener('change', refreshStatusHint);
    }

    // 3. Meminta konfirmasi sebelum menyetujui dokumen dan mencegah pengiriman ganda
    if (formRevisi) {
        formRevisi.addEventListener('submit', (event) => {
            // Meminta konfirmasi tambahan jika pengguna memilih status "disetujui"
            if (selectStatus && selectStatus.value === 'disetujui') {
                const yakin = window.confirm('Apakah Anda yakin ingin mengubah status dokumen menjadi Disetujui?');
                if (!yakin) {
                    // Membatalkan pengiriman form jika pengguna menekan Batal
                    event.preventDefault();
                    return;
                }
            }

            // Menonaktifkan tombol kirim sementara agar form tidak terkirim dua kali secara tidak sengaja
            if (btnSubmit) {
                btnSubmit.disabled = true;
                btnSubmit.classList.add('opacity-60', 'cursor-not-allowed');
                btnSubmit.textContent = 'Mengirim...';
            }
        });
    }
});