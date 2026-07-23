const fotoInput = document.getElementById('foto');
const preview = document.getElementById('preview');
const uploadContent = document.getElementById('upload-content');


fotoInput.addEventListener('change', function () {

    const file = this.files[0];

    if (file) {

        const reader = new FileReader();

        reader.onload = function(e) {

            preview.src = e.target.result;

            preview.classList.remove('hidden');
            uploadContent.classList.add('hidden');

        }

        reader.readAsDataURL(file);
    }

});