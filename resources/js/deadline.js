document.addEventListener('DOMContentLoaded', () => {
    // Otomatis menyembunyikan pesan notifikasi sukses setelah 4 detik
    const alerts = document.querySelectorAll('.alert-auto-hide');
    alerts.forEach((alert) => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 4000);
    });
});