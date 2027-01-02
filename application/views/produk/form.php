<?php
    $nilai = $produk ?: [
        'produk_kode'      => '',
        'produk_name'      => '',
        'kategori_id'      => '',
        'produk_harga'     => '',
        'produk_stok'      => 0,
        'produk_kondisi'   => 'baru',
        'produk_deskripsi' => '',
        'produk_gambar'    => NULL,
        'produk_status'    => 1,
    ];
?>
<div class="card">
    <?= form_open_multipart($action, ['id' => 'form-produk']) ?>
    <div class="card-body">
        <div class="row">
            <!-- Kolom kiri: gambar produk -->
            <div class="col-md-4 text-center mb-3">
                <img id="foto-preview" src="<?= gambar_url($nilai['produk_gambar']) ?>"
                     class="img-fluid rounded mb-3" alt="Gambar produk" style="max-height:240px;object-fit:cover;">
                <div>
                    <label for="produk_gambar" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-camera"></i> Pilih Gambar
                    </label>
                    <input type="file" id="produk_gambar" name="produk_gambar"
                           class="visually-hidden" accept="image/jpeg,image/png">
                </div>
                <small class="text-body-secondary">JPG atau PNG, maks 2 MB</small>
                <?php if (!empty($error_foto)) : ?>
                    <div class="text-danger small mt-2"><?= html_escape($error_foto) ?></div>
                <?php endif; ?>
            </div>

            <!-- Kolom kanan: data produk -->
            <div class="col-md-8">
                <div class="mb-3">
                    <label for="produk_kode" class="form-label">Kode Produk</label>
                    <input type="text" id="produk_kode" name="produk_kode"
                           class="form-control <?= form_error('produk_kode') ? 'is-invalid' : '' ?>"
                           value="<?= set_value('produk_kode', $nilai['produk_kode']) ?>"
                           required maxlength="10" data-rule-alphanumeric="true">
                    <?= form_error('produk_kode', '<div class="invalid-feedback" id="produk_kode-error">', '</div>') ?>
                </div>

                <div class="mb-3">
                    <label for="produk_name" class="form-label">Nama Produk</label>
                    <input type="text" id="produk_name" name="produk_name"
                           class="form-control <?= form_error('produk_name') ? 'is-invalid' : '' ?>"
                           value="<?= set_value('produk_name', $nilai['produk_name']) ?>"
                           required minlength="3" maxlength="100">
                    <?= form_error('produk_name', '<div class="invalid-feedback" id="produk_name-error">', '</div>') ?>
                </div>

                <div class="mb-3">
                    <label for="kategori_id" class="form-label">Kategori</label>
                    <select id="kategori_id" name="kategori_id" required
                            class="form-select pilih-cari <?= form_error('kategori_id') ? 'is-invalid' : '' ?>">
                        <option value="">-- Pilih kategori --</option>
                        <?php foreach ($kategori as $k) : ?>
                            <option value="<?= $k['kategori_id'] ?>"
                                <?= set_select('kategori_id', $k['kategori_id'], $k['kategori_id'] == $nilai['kategori_id']) ?>>
                                <?= html_escape($k['kategori_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?= form_error('kategori_id', '<div class="invalid-feedback" id="kategori_id-error">', '</div>') ?>
                </div>

                <div class="mb-3">
                    <label for="produk_harga" class="form-label">Harga</label>
                    <input type="number" id="produk_harga" name="produk_harga"
                           class="form-control <?= form_error('produk_harga') ? 'is-invalid' : '' ?>"
                           value="<?= set_value('produk_harga', $nilai['produk_harga']) ?>"
                           required min="1">
                    <?= form_error('produk_harga', '<div class="invalid-feedback" id="produk_harga-error">', '</div>') ?>
                </div>

                <div class="mb-3">
                    <label for="produk_stok" class="form-label">Stok</label>
                    <input type="number" id="produk_stok" name="produk_stok"
                           class="form-control <?= form_error('produk_stok') ? 'is-invalid' : '' ?>"
                           value="<?= set_value('produk_stok', $nilai['produk_stok']) ?>"
                           required min="0">
                    <?= form_error('produk_stok', '<div class="invalid-feedback" id="produk_stok-error">', '</div>') ?>
                </div>

                <!-- Radio berbentuk tombol -->
                <div class="mb-3">
                    <span class="form-label d-block">Kondisi</span>
                    <?php $salah = form_error('produk_kondisi') ? 'is-invalid' : ''; ?>
                    <input type="radio" class="btn-check <?= $salah ?>" name="produk_kondisi"
                           id="kondisi_baru" value="baru" required
                           <?= set_radio('produk_kondisi', 'baru', $nilai['produk_kondisi'] === 'baru') ?>>
                    <label class="btn btn-outline-primary" for="kondisi_baru">Baru</label>
                    <input type="radio" class="btn-check <?= $salah ?>" name="produk_kondisi"
                           id="kondisi_bekas" value="bekas"
                           <?= set_radio('produk_kondisi', 'bekas', $nilai['produk_kondisi'] === 'bekas') ?>>
                    <label class="btn btn-outline-secondary" for="kondisi_bekas">Bekas</label>
                    <?= form_error('produk_kondisi', '<div class="invalid-feedback" id="produk_kondisi-error">', '</div>') ?>
                </div>

                <!-- Switch Dijual -->
                <div class="mb-3 form-check form-switch">
                    <input type="hidden" name="produk_status" value="0">
                    <input class="form-check-input" type="checkbox" id="produk_status" name="produk_status" value="1"
                           <?= set_checkbox('produk_status', '1', $nilai['produk_status'] == 1) ?>>
                    <label class="form-check-label" for="produk_status">Dijual</label>
                </div>

                <!-- Deskripsi Summernote -->
                <div class="mb-3">
                    <label for="produk_deskripsi" class="form-label">Deskripsi</label>
                    <textarea id="produk_deskripsi" name="produk_deskripsi" rows="5"
                              class="form-control editor <?= form_error('produk_deskripsi') ? 'is-invalid' : '' ?>"
                    ><?= set_value('produk_deskripsi', $nilai['produk_deskripsi']) ?></textarea>
                    <?= form_error('produk_deskripsi', '<div class="text-danger small">', '</div>') ?>
                </div>
            </div>
        </div>
    </div>
    <div class="card-footer">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Simpan
        </button>
        <a href="<?= site_url('produk') ?>" class="btn btn-secondary">Batal</a>
    </div>
    <?= form_close() ?>
</div>

<!-- Modal potong gambar -->
<div class="modal fade" id="modal-crop" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Potong Gambar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-8">
                        <img id="crop-gambar" src="" alt="crop" style="max-width:100%;">
                    </div>
                    <div class="col-md-4">
                        <div class="crop-preview rounded-circle overflow-hidden mx-auto" style="width:120px;height:120px;"></div>
                        <div class="d-grid gap-2 mt-3">
                            <button type="button" id="crop-putar" class="btn btn-outline-secondary btn-sm">Putar</button>
                            <button type="button" id="crop-besar" class="btn btn-outline-secondary btn-sm">Perbesar</button>
                            <button type="button" id="crop-kecil" class="btn btn-outline-secondary btn-sm">Perkecil</button>
                            <button type="button" id="crop-pakai" class="btn btn-primary btn-sm">Potong & Pakai</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
