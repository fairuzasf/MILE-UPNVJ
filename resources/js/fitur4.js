document.addEventListener('DOMContentLoaded', () => {
    const MAX_BYTES = 5 * 1024 * 1024; // 5 MB

    document.querySelectorAll('input[type="file"][data-file-preview]').forEach((input) => {
        input.addEventListener('change', () => {
            const target = document.getElementById(input.dataset.filePreview);
            if (!target) return;

            const file = input.files?.[0];
            if (!file) {
                target.textContent = '';
                return;
            }

            const sizeMb = (file.size / (1024 * 1024)).toFixed(2);
            if (file.size > MAX_BYTES) {
                target.textContent = `Peringatan: ${file.name} (${sizeMb} MB) melebihi batas 5 MB.`;
                target.className = 'mt-1 text-xs font-semibold text-red-600';
            } else {
                target.textContent = `Dipilih: ${file.name} (${sizeMb} MB)`;
                target.className = 'mt-1 text-xs text-gray-600';
            }
        });
    });

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            if (!confirm(form.dataset.confirm)) {
                e.preventDefault();
            }
        });
    });
});
