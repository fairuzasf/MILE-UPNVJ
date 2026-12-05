document.addEventListener('DOMContentLoaded', () => {
    // konfirmasi sebelum form dikirim
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            if (!confirm(form.dataset.confirm)) {
                e.preventDefault();
            }
        });
    });

    // cek ukuran poster dan tampilkan pratinjau
    const poster = document.getElementById('poster');
    const preview = document.getElementById('poster-preview');

    if (poster) {
        poster.addEventListener('change', () => {
            const file = poster.files[0];
            if (!file) return;

            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran poster melebihi 2 MB.');
                poster.value = '';
                if (preview) preview.hidden = true;
                return;
            }

            if (preview) {
                preview.src = URL.createObjectURL(file);
                preview.hidden = false;
            }
        });
    }
});