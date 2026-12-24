// =====================================================
// SPK Rekomendasi Kue Favorit - main.js (vanilla JS)
// =====================================================

// Konfirmasi sebelum hapus data
document.addEventListener('click', function (e) {
    const target = e.target.closest('.btn-confirm-delete');
    if (target) {
        const msg = target.dataset.msg || 'Yakin ingin menghapus data ini?';
        if (!confirm(msg)) {
            e.preventDefault();
        }
    }
});

// Auto-hide alert setelah beberapa detik
document.addEventListener('DOMContentLoaded', function () {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function (el) {
        setTimeout(function () {
            el.style.transition = 'opacity 0.5s';
            el.style.opacity = '0';
            setTimeout(function () { el.remove(); }, 500);
        }, 4000);
    });
});

// Filter pencarian sederhana pada tabel (client-side)
function filterTable(inputId, tableId) {
    const input = document.getElementById(inputId);
    const table = document.getElementById(tableId);
    if (!input || !table) return;

    input.addEventListener('keyup', function () {
        const keyword = input.value.toLowerCase();
        const rows = table.querySelectorAll('tbody tr');
        rows.forEach(function (row) {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(keyword) ? '' : 'none';
        });
    });
}

// Print halaman saat ini
function printPage() {
    window.print();
}

// Toggle sidebar di layar kecil (mobile)
document.addEventListener('DOMContentLoaded', function () {
    const toggleBtn = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');

    if (toggleBtn && sidebar && overlay) {
        toggleBtn.addEventListener('click', function () {
            sidebar.classList.toggle('open');
            overlay.classList.toggle('open');
        });
        overlay.addEventListener('click', function () {
            sidebar.classList.remove('open');
            overlay.classList.remove('open');
        });
    }
});
