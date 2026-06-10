document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('karyawanForm');

    if (form) {
        form.addEventListener('submit', function () {
            const btn = this.querySelector('button[type="submit"]');
            if (btn) {
                btn.innerHTML = '<i class="ph ph-spinner-gap" style="animation: spin 1s linear infinite;"></i> Mengirim...';
                btn.disabled = true;
            }
        });
    }

    document.querySelectorAll('.likert-radio').forEach(radio => {
        radio.addEventListener('change', function () {
            const groupName = this.getAttribute('name');
            document.querySelectorAll(`input[name="${groupName}"]`).forEach(r => {
                r.closest('.likert-option').classList.remove('selected');
            });
            if (this.checked) {
                this.closest('.likert-option').classList.add('selected');
            }
        });
    });

    if (!document.getElementById('spin-animation')) {
        const style = document.createElement('style');
        style.id = 'spin-animation';
        style.innerHTML = `@keyframes spin { 100% { transform: rotate(360deg); } }`;
        document.head.appendChild(style);
    }
});
