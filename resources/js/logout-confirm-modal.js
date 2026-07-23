document.addEventListener('DOMContentLoaded', () => {

    document.querySelectorAll('.logout-form').forEach(form => {

        form.addEventListener('submit', function (e) {

            e.preventDefault();

                Swal.fire({
                    title: 'Konfirmasi Logout',
                    text: 'Apakah Anda yakin ingin keluar?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, Logout',
                    cancelButtonText: 'Batal',
                    reverseButtons: true

                }).then((result) => {

                    if (result.isConfirmed) {
                        form.submit();
                    }

                });

        });

    });

});
