import Swal from 'sweetalert2';

window.previewImage = function (imageUrl) {
    Swal.fire({
        html: `
            <img
                src="${imageUrl}"
                style="max-width:100%; max-height:80vh; border-radius:12px;"
            >
        `,
        showCloseButton: true,
        showConfirmButton: false,
        width: 'auto',
        padding: '1rem',
    });
};