document.addEventListener('DOMContentLoaded', function () {
    const fileInput = document.getElementById('file_dokumen');
    if (fileInput) {
        fileInput.addEventListener('change', function () {
            const file = this.files[0];
            if (file && file.size > 5 * 1024 * 1024) {
                alert('Ukuran berkas melebihi batas maksimal 5MB.');
                this.value = '';
            }
        });
    }
});