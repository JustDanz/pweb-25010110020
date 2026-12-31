var flash = document.getElementById('flash').dataset;

// DataTables
if (document.querySelector('#tabel-data')) {
    new DataTable('#tabel-data', {
        language: { url: flash.assets + 'js/dataTables.id.json' },
        columnDefs: [{ targets: 'tanpa-urut', orderable: false }]
    });
}

// Notifikasi sukses
if (flash.success) {
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: flash.success,
        timer: 2000,
        timerProgressBar: true,
        showConfirmButton: false
    });
}

// Notifikasi error (flash)
if (flash.error) {
    Swal.fire({
        icon: 'error',
        title: 'Gagal',
        text: flash.error
    });
}

// Konfirmasi hapus
document.addEventListener('submit', function (e) {
    var form = e.target.closest('.form-hapus');
    if (!form) return;

    e.preventDefault();
    Swal.fire({
        icon: 'warning',
        title: 'Hapus data ini?',
        text: 'Data yang sudah dihapus tidak bisa dikembalikan.',
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#dc3545'
    }).then(function (hasil) {
        if (hasil.isConfirmed) {
            form.submit();
        }
    });
});

// Aturan kustom jQuery Validation
if (window.jQuery && $.validator) {
    $.validator.addMethod('alphanumeric', function (value, element) {
        return this.optional(element) || /^[a-zA-Z0-9]+$/.test(value);
    }, 'Hanya boleh berisi huruf dan angka.');
}

// Validasi browser
function setupValidate(selector) {
    if (!document.querySelector(selector)) return;
    $(selector).validate({
        ignore: ':hidden, .note-editor *',
        errorElement: 'div',
        errorClass: 'invalid-feedback',
        highlight: function (el) { $(el).addClass('is-invalid'); },
        unhighlight: function (el) { $(el).removeClass('is-invalid'); },
        errorPlacement: function (error, el) {
            el.closest('.mb-3').append(error);
        }
    });
}
setupValidate('#form-kategori');
setupValidate('#form-produk');

// Select2
if (window.jQuery) {
    $('.pilih-cari').select2({
        theme: 'bootstrap-5',
        width: '100%',
        language: 'id'
    }).on('change', function () {
        $(this).valid();
    });
}

// Summernote
if (window.jQuery) {
    $(function () {
        $('.editor').summernote({
            lang: 'id-ID',
            height: 180,
            dialogsInBody: true,
            toolbar: [
                ['gaya', ['style']],
                ['huruf', ['bold', 'italic', 'underline', 'clear']],
                ['paragraf', ['ul', 'ol']],
                ['sisip', ['link']],
                ['lihat', ['codeview']]
            ],
            callbacks: {
                onImageUpload: function () {
                    Swal.fire({ icon: 'info', title: 'Editor ini hanya untuk teks' });
                }
            }
        });
    });
}

// Foto/gambar: pilih, potong, preview
var inputFoto = document.getElementById('produk_gambar');
if (inputFoto) {
    var modalCrop = new bootstrap.Modal('#modal-crop');
    var gambar = document.getElementById('crop-gambar');
    var fotoDipakai = new DataTransfer();
    var cropper = null;

    var tolakFoto = function (pesan) {
        inputFoto.files = fotoDipakai.files;
        Swal.fire({ icon: 'error', title: 'Gambar ditolak', text: pesan });
    };

    inputFoto.addEventListener('change', function () {
        var file = inputFoto.files[0];
        if (!file) {
            inputFoto.files = fotoDipakai.files;
            return;
        }

        if (!['image/jpeg', 'image/png'].includes(file.type)) {
            return tolakFoto('Gunakan file JPG atau PNG.');
        }
        if (file.size > 10 * 1024 * 1024) {
            return tolakFoto('Ukuran file maksimal 10 MB.');
        }

        gambar.onload = function () { modalCrop.show(); };
        gambar.onerror = function () { tolakFoto('File rusak atau bukan gambar.'); };
        gambar.src = URL.createObjectURL(file);
    });

    $('#modal-crop').on('shown.bs.modal', function () {
        cropper = new Cropper(gambar, {
            aspectRatio: 1,
            viewMode: 1,
            autoCropArea: 1,
            dragMode: 'move',
            preview: '.crop-preview'
        });
    }).on('hidden.bs.modal', function () {
        if (cropper) { cropper.destroy(); cropper = null; }
        inputFoto.files = fotoDipakai.files;
    });

    $('#crop-putar').on('click', function () { if (cropper) cropper.rotate(90); });
    $('#crop-besar').on('click', function () { if (cropper) cropper.zoom(0.1); });
    $('#crop-kecil').on('click', function () { if (cropper) cropper.zoom(-0.1); });

    $('#crop-pakai').on('click', function () {
        if (!cropper) return;
        var kanvas = cropper.getCroppedCanvas({ width: 400, height: 400, fillColor: '#fff' });
        kanvas.toBlob(function (blob) {
            fotoDipakai = new DataTransfer();
            fotoDipakai.items.add(new File([blob], 'foto.jpg', { type: 'image/jpeg' }));
            document.getElementById('foto-preview').src = URL.createObjectURL(blob);
            modalCrop.hide();
        }, 'image/jpeg', 0.9);
    });
}