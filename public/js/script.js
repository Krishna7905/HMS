
document.addEventListener('DOMContentLoaded', function () {

    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            setTimeout(() => alert.remove(), 400);
        }, 4000);
    });

    const table = document.querySelector('#patientsTable');
    if (table) {
        $(table).DataTable({
            pageLength: 5,
            lengthChange: false,
            responsive: true,
            language: {
                searchPlaceholder: "Search records...",
                search: "",
                paginate: {
                    previous: "<",
                    next: ">"
                }
            }
        });
    }
    document.querySelectorAll('.btn').forEach(btn => {
        btn.addEventListener('click', () => {
            btn.classList.add('clicked');
            setTimeout(() => btn.classList.remove('clicked'), 200);
        });
    });
});
