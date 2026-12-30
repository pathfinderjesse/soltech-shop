// SolTech Shop - Custom Vanilla JS (Bootstrap 5, zero jQuery)
document.addEventListener('DOMContentLoaded', function () {
    // Enable Bootstrap 5 tooltips anywhere data-bs-toggle="tooltip" is used
    const tooltipTriggers = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltipTriggers.forEach(function (el) {
        new bootstrap.Tooltip(el);
    });

    // Delete confirmation handler (activated when #form-delete exists in Batch 3)
    document.querySelectorAll('.btn-delete').forEach(function (button) {
        button.addEventListener('click', function (event) {
            event.preventDefault();
            const message = this.getAttribute('data-confirm') || 'Are you sure you want to delete this record?';
            if (confirm(message)) {
                const action = this.getAttribute('href');
                const form = document.getElementById('form-delete');
                if (form) {
                    form.setAttribute('action', action);
                    form.submit();
                }
            }
        });
    });
});
