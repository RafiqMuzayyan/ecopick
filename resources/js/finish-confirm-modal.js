document.addEventListener('DOMContentLoaded', () => {

    document.querySelectorAll('.finish-form').forEach(form => {

        form.addEventListener('submit', function (e) {

            e.preventDefault();

                Swal.fire({
                    title: 'Tandai sebagai selesai?',
                    text: 'Laporan ini akan ditandai sebagai selesai.',
                    icon: 'info',
                    showCancelButton: true,
                    confirmButtonColor: '#10b981',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, Tandai Selesai',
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
