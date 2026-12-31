<div class="row g-4">
    <div class="col-lg-5">
        <div class="card detail-media-card">
            <div class="card-body">
                <div class="detail-media">
                    <img src="<?= gambar_url($produk['produk_gambar']) ?>" alt="gambar <?= html_escape($produk['produk_name']) ?>">
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center gap-3">
                    <span class="icon-tile bg-amber-subtle"><i class="bi bi-box-seam"></i></span>
                    <div>
                        <h3 class="card-title"><?= html_escape($produk['produk_name']) ?></h3>
                        <div class="detail-badges">
                            <span class="badge-soft <?= $produk['produk_status'] ? 'sukses' : 'mati' ?>">
                                <?= $produk['produk_status'] ? 'Dijual' : 'Tidak dijual' ?>
                            </span>
                            <span class="badge-soft <?= $produk['produk_kondisi'] === 'baru' ? 'baru' : 'bekas' ?>">
                                <?= html_escape(ucfirst($produk['produk_kondisi'])) ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="d-flex align-items-baseline gap-2">
                    <span class="detail-price"><?= rupiah($produk['produk_harga']) ?></span>
                    <span class="text-muted small">/ unit</span>
                </div>

                <div class="detail-info">
                    <div class="info-item">
                        <span class="info-label">Kode Produk</span>
                        <span class="info-value"><?= html_escape($produk['produk_kode']) ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Nama Produk</span>
                        <span class="info-value"><?= html_escape($produk['produk_name']) ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Kategori</span>
                        <span class="info-value"><?= html_escape($produk['kategori_name']) ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Harga</span>
                        <span class="info-value"><?= rupiah($produk['produk_harga']) ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Stok</span>
                        <span class="info-value"><?= html_escape($produk['produk_stok']) ?> unit</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Kondisi</span>
                        <span class="info-value"><?= html_escape(ucfirst($produk['produk_kondisi'])) ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Status</span>
                        <span class="info-value"><?= $produk['produk_status'] ? 'Dijual' : 'Tidak dijual' ?></span>
                    </div>
                </div>

                <hr class="my-4">

                <h5 class="fw-bold mb-2">Deskripsi</h5>
                <div class="deskripsi">
                    <?php if (trim(strip_tags((string) $produk['produk_deskripsi'])) !== '') : ?>
                        <?= $produk['produk_deskripsi'] ?>
                    <?php else : ?>
                        <p class="text-muted mb-0">Belum ada deskripsi untuk produk ini.</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card-footer">
                <a href="<?= site_url('produk') ?>" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
                <a href="<?= site_url('produk/edit/' . $produk['produk_id']) ?>" class="btn btn-warning">
                    <i class="bi bi-pencil-square"></i> Ubah
                </a>
            </div>
        </div>
    </div>
</div>
