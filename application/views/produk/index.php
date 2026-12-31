<div class="card">
    <div class="card-header">
        <div class="d-flex align-items-center gap-3">
            <span class="icon-tile bg-amber-subtle"><i class="bi bi-box-seam"></i></span>
            <div>
                <h3 class="card-title">Daftar Produk</h3>
                <p class="card-subtitle">Semua produk toko beserta kategori, harga, stok, dan statusnya.</p>
            </div>
        </div>
        <div class="card-tools">
            <a href="<?= site_url('produk/create') ?>" class="btn btn-primary btn-sm px-3">
                <i class="bi bi-plus-lg"></i> Tambah Data
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="tabel-data" class="table table-hover align-middle w-100">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th class="tanpa-urut">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($produk as $key => $p) : ?>
                        <tr>
                            <td class="text-muted"><?= $key + 1 ?></td>
                            <td>
                                <img src="<?= gambar_url($p['produk_gambar']) ?>" alt="gambar <?= html_escape($p['produk_name']) ?>" class="produk-thumb">
                            </td>
                            <td><span class="kode-chip"><?= html_escape($p['produk_kode']) ?></span></td>
                            <td class="fw-semibold"><?= html_escape($p['produk_name']) ?></td>
                            <td><span class="kategori-chip"><?= html_escape($p['kategori_name']) ?></span></td>
                            <td class="harga-text"><?= rupiah($p['produk_harga']) ?></td>
                            <td><?= html_escape($p['produk_stok']) ?></td>
                            <td>
                                <?php if ($p['produk_status']) : ?>
                                    <span class="badge-soft sukses">Dijual</span>
                                <?php else : ?>
                                    <span class="badge-soft mati">Tidak dijual</span>
                                <?php endif; ?>
                            </td>
                            <td class="tanpa-urut">
                                <div class="aksi">
                                    <a href="<?= site_url('produk/detail/' . $p['produk_id']) ?>" class="btn btn-sm btn-info" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?= site_url('produk/edit/' . $p['produk_id']) ?>" class="btn btn-sm btn-warning" title="Ubah">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <?= form_open('produk/delete/' . $p['produk_id'], ['class' => 'd-inline form-hapus']) ?>
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    <?= form_close() ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
