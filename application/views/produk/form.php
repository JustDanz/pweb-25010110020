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
    <div class="card-header">
        <div class="d-flex align-items-center gap-3">
            <span class="icon-tile bg-amber-subtle"><i class="bi bi-box-seam"></i></span>
            <div>
                <h3 class="card-title"><?= $produk ? 'Ubah Produk' : 'Tambah Produk' ?></h3>
                <p class="card-subtitle">Lengkapi data produk, lalu simpan perubahan.</p>
            </div>
        </div>
    </div>

    <div class="card-body">
        <div class="row g-4">

            <!-- Kolom kiri: gambar produk -->
            <div class="col-lg-4">
                <div class="upload-panel">
                    <div class="upload-frame">
                        <img id="foto-preview" src="<?= gambar_url($nilai['produk_gambar']) ?>" alt="Gambar produk">
                    </div>
                    <label for="produk_gambar" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-camera"></i> Pilih Gambar
                    </label>
                    <input type="file" id="produk_gambar" name="produk_gambar"
                           class="visually-hidden" accept="image/jpeg,image/png">
                    <small class="text-body-secondary d-block mt-2">JPG atau PNG, maks 2 MB. Gambar akan dipotong 1:1.</small>
                    <?php if (!empty($error_foto)) : ?>
                        <div class="text-danger small mt-2"><?= html_escape($error_foto) ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Kolom kanan: data produk -->
            <div class="col-lg-8">
                <h6 class="form-section-title">Informasi Produk</h6>

                <div class="row g-3">
                    <div class="col-md-5">
                        <div class="mb-3">
                            <label for="produk_kode" class="form-label">Kode Produk</label>
                            <input type="text" id="produk_kode" name="produk_kode"
                                   class="form-control <?= form_error('produk_kode') ? 'is-invalid' : '' ?>"
                                   value="<?= set_value('produk_kode', $nilai['produk_kode']) ?>"
                                   placeholder="Contoh: ELK001"
                                   required maxlength="10" data-rule-alphanumeric="true">
                            <?= form_error('produk_kode', '<div class="invalid-feedback" id="produk_kode-error">', '</div>') ?>
                            <div class="form-text">Huruf dan angka, maksimal 10 karakter.</div>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="mb-3">
                            <label for="produk_name" class="form-label">Nama Produk</label>
                            <input type="text" id="produk_name" name="produk_name"
                                   class="form-control <?= form_error('produk_name') ? 'is-invalid' : '' ?>"
                                   value="<?= set_value('produk_name', $nilai['produk_name']) ?>"
                                   placeholder="Contoh: Speaker Bluetooth Portable"
                                   required minlength="3" maxlength="100">
                            <?= form_error('produk_name', '<div class="invalid-feedback" id="produk_name-error">', '</div>') ?>
                        </div>
                    </div>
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

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="produk_harga" class="form-label">Harga (Rp)</label>
                            <input type="number" id="produk_harga" name="produk_harga"
                                   class="form-control <?= form_error('produk_harga') ? 'is-invalid' : '' ?>"
                                   value="<?= set_value('produk_harga', $nilai['produk_harga']) ?>"
                                   placeholder="Contoh: 250000" required min="1">
                            <?= form_error('produk_harga', '<div class="invalid-feedback" id="produk_harga-error">', '</div>') ?>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="produk_stok" class="form-label">Stok</label>
                            <input type="number" id="produk_stok" name="produk_stok"
                                   class="form-control <?= form_error('produk_stok') ? 'is-invalid' : '' ?>"
                                   value="<?= set_value('produk_stok', $nilai['produk_stok']) ?>"
                                   placeholder="Contoh: 10" required min="0">
                            <?= form_error('produk_stok', '<div class="invalid-feedback" id="produk_stok-error">', '</div>') ?>
                        </div>
                    </div>
                </div>

                <h6 class="form-section-title">Kondisi dan Status</h6>

                <!-- Radio berbentuk tombol -->
                <div class="mb-3">
                    <span class="form-label d-block">Kondisi</span>
                    <?php $salah = form_error('produk_kondisi') ? 'is-invalid' : ''; ?>
                    <div class="d-flex gap-2 flex-wrap">
                        <input type="radio" class="btn-check <?= $salah ?>" name="produk_kondisi"
                               id="kondisi_baru" value="baru" required
                               <?= set_radio('produk_kondisi', 'baru', $nilai['produk_kondisi'] === 'baru') ?>>
                        <label class="btn btn-outline-primary" for="kondisi_baru">
                            <i class="bi bi-stars me-1"></i> Baru
                        </label>
                        <input type="radio" class="btn-check <?= $salah ?>" name="produk_kondisi"
                               id="kondisi_bekas" value="bekas"
                               <?= set_radio('produk_kondisi', 'bekas', $nilai['produk_kondisi'] === 'bekas') ?>>
                        <label class="btn btn-outline-secondary" for="kondisi_bekas">
                            <i class="bi bi-arrow-repeat me-1"></i> Bekas
                        </label>
                    </div>
                    <?= form_error('produk_kondisi', '<div class="invalid-feedback d-block" id="produk_kondisi-error">', '</div>') ?>
                </div>

                <!-- Switch Dijual -->
                <div class="mb-4 form-switch-box">
                    <div>
                        <label class="form-label mb-0 d-block" for="produk_status">Status Dijual</label>
                        <p class="ket">Aktifkan jika produk ini sedang dijual di toko.</p>
                    </div>
                    <div class="form-check form-switch mb-0">
                        <input type="hidden" name="produk_status" value="0">
                        <input class="form-check-input" type="checkbox" id="produk_status" name="produk_status" value="1"
                               <?= set_checkbox('produk_status', '1', $nilai['produk_status'] == 1) ?>>
                    </div>
                </div>

                <h6 class="form-section-title">Deskripsi</h6>

                <!-- Deskripsi Summernote -->
                <div class="mb-3">
                    <label for="produk_deskripsi" class="form-label">Deskripsi Produk</label>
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
        <a href="<?= site_url('produk') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Batal
        </a>
    </div>
    <?= form_close() ?>
</div>

<!-- Modal potong gambar -->
<div class="modal fade" id="modal-crop" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-crop me-1"></i> Potong Gambar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3 align-items-center">
                    <div class="col-md-8">
                        <img id="crop-gambar" src="" alt="crop" style="max-width:100%;">
                    </div>
                    <div class="col-md-4">
                        <div class="crop-preview rounded-circle overflow-hidden mx-auto" style="width:120px;height:120px;"></div>
                        <div class="d-grid gap-2 mt-3">
                            <button type="button" id="crop-putar" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-clockwise me-1"></i> Putar</button>
                            <button type="button" id="crop-besar" class="btn btn-outline-secondary btn-sm"><i class="bi bi-zoom-in me-1"></i> Perbesar</button>
                            <button type="button" id="crop-kecil" class="btn btn-outline-secondary btn-sm"><i class="bi bi-zoom-out me-1"></i> Perkecil</button>
                            <button type="button" id="crop-pakai" class="btn btn-primary btn-sm"><i class="bi bi-check-lg me-1"></i> Potong & Pakai</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
