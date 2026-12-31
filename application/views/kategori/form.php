<?php
    $nilai = $kategori ?: [
        'kategori_name'       => '',
        'kategori_keterangan' => '',
    ];
?>
<div class="card">
    <?= form_open($action, ['id' => 'form-kategori']) ?>
    <div class="card-header">
        <div class="d-flex align-items-center gap-3">
            <span class="icon-tile bg-primary-subtle"><i class="bi bi-tags"></i></span>
            <div>
                <h3 class="card-title"><?= $kategori ? 'Ubah Kategori' : 'Tambah Kategori' ?></h3>
                <p class="card-subtitle">Isi nama kategori dan keterangan singkat.</p>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="mb-3">
                    <label for="kategori_name" class="form-label">Nama Kategori</label>
                    <input type="text" id="kategori_name" name="kategori_name"
                           class="form-control <?= form_error('kategori_name') ? 'is-invalid' : '' ?>"
                           value="<?= set_value('kategori_name', $nilai['kategori_name']) ?>"
                           placeholder="Contoh: Audio & Video"
                           required minlength="3" maxlength="50">
                    <?= form_error('kategori_name', '<div class="invalid-feedback" id="kategori_name-error">', '</div>') ?>
                    <div class="form-text">Minimal 3 karakter, maksimal 50 karakter.</div>
                </div>

                <div class="mb-2">
                    <label for="kategori_keterangan" class="form-label">Keterangan</label>
                    <textarea id="kategori_keterangan" name="kategori_keterangan" rows="3"
                              class="form-control <?= form_error('kategori_keterangan') ? 'is-invalid' : '' ?>"
                              placeholder="Tulis deskripsi singkat kategori (opsional)"
                              maxlength="255"><?= set_value('kategori_keterangan', $nilai['kategori_keterangan']) ?></textarea>
                    <?= form_error('kategori_keterangan', '<div class="invalid-feedback" id="kategori_keterangan-error">', '</div>') ?>
                    <div class="form-text">Opsional, maksimal 255 karakter.</div>
                </div>
            </div>
        </div>
    </div>
    <div class="card-footer">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Simpan
        </button>
        <a href="<?= site_url('kategori') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Batal
        </a>
    </div>
    <?= form_close() ?>
</div>
