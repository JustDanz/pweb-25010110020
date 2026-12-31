            </div>
        </div>
    </main>

    <footer class="app-footer">
        <div class="float-end d-none d-sm-inline">Tugas 4 Pemrograman Web</div>
        <strong>Toko Elektronik Sinar Jaya</strong> &middot; CodeIgniter 3 &copy; <?= date('Y') ?>
    </footer>

</div>

<!-- Pesan dari flashdata, dibaca JavaScript di bawah -->
<div id="flash" data-success="<?= html_escape($this->session->flashdata('success')) ?>" data-error="<?= html_escape($this->session->flashdata('error')) ?>" data-assets="<?= base_url('assets/') ?>" hidden></div>

<script src="<?= base_url('assets/js/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/js/adminlte.min.js') ?>"></script>
<script src="<?= base_url('assets/js/dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/js/dataTables.bootstrap5.min.js') ?>"></script>
<script src="<?= base_url('assets/js/sweetalert2.all.min.js') ?>"></script>
<script src="<?= base_url('assets/js/jquery.validate.min.js') ?>"></script>
<script src="<?= base_url('assets/js/jquery.validate.id.min.js') ?>"></script>
<script src="<?= base_url('assets/js/cropper.min.js') ?>"></script>
<script src="<?= base_url('assets/js/select2.min.js') ?>"></script>
<script src="<?= base_url('assets/js/select2.id.js') ?>"></script>
<script src="<?= base_url('assets/js/summernote-bs5.min.js') ?>"></script>
<script src="<?= base_url('assets/js/summernote-id-ID.min.js') ?>"></script>
<script src="<?= base_url('assets/js/app.js') ?>"></script>

</body>
</html>
