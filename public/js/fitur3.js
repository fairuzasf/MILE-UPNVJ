document.addEventListener('DOMContentLoaded', () => {
    const formRevisi = document.getElementById('form-revisi');
    const textareaBody = document.getElementById('body');
    const selectStatus = document.getElementById('status');
    const hintStatus = document.getElementById('status-hint');
    const btnSubmit = document.getElementById('btn-submit-revisi');

    const MAX_CHARS = 2000;

    if (textareaBody) {
        const counterEl = document.createElement('p');
        counterEl.id = 'revisi-char-counter';
        counterEl.className = 'mt-1 text-xs text-gray-500 text-right';
        textareaBody.insertAdjacentElement('afterend', counterEl);

        const refreshCounter = () => {
            const length = textareaBody.value.length;
            counterEl.textContent = `${length} / ${MAX_CHARS} karakter`;

            counterEl.classList.remove('revisi-counter-warn', 'revisi-counter-over');

            if (length > MAX_CHARS) {
                counterEl.classList.add('revisi-counter-over');
            } else if (length >= MAX_CHARS - 100) {
                counterEl.classList.add('revisi-counter-warn');
            }
        };

        refreshCounter();
        textareaBody.addEventListener('input', refreshCounter);
    }

    if (selectStatus && hintStatus) {
        const statusDescriptions = {
            '': 'Status dokumen tidak akan diubah saat catatan revisi dikirim.',
            'dikirim': 'Status akan diatur menjadi Dikirim.',
            'direvisi': 'Status akan diatur menjadi Direvisi (menandakan perlu perbaikan dari mahasiswa).',
            'disetujui': 'Status akan diatur menjadi Disetujui (dokumen dinyatakan diterima).'
        };

        const refreshStatusHint = () => {
            hintStatus.textContent = statusDescriptions[selectStatus.value] ?? '';
        };

        refreshStatusHint();
        selectStatus.addEventListener('change', refreshStatusHint);
    }

    if (formRevisi) {
        formRevisi.addEventListener('submit', (event) => {
            if (selectStatus && selectStatus.value === 'disetujui') {
                const yakin = window.confirm('Apakah Anda yakin ingin mengubah status dokumen menjadi Disetujui?');
                if (!yakin) {
                    event.preventDefault();
                    return;
                }
            }

            if (btnSubmit) {
                btnSubmit.disabled = true;
                btnSubmit.classList.add('opacity-60', 'cursor-not-allowed');
                btnSubmit.textContent = 'Mengirim...';
            }
        });
    }
});