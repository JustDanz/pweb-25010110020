<div class="card">
    <div class="card-header">
        <h3 class="card-title"><?= html_escape($produk['produk_name']) ?></h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 text-center mb-3">
                <img src="<?= gambar_url($produk['produk_gambar']) ?>" alt="gambar" class="img-fluid rounded">
            </div>
            <div class="col-md-8">
                <table class="table table-bordered w-auto mb-0">
                    <tr>
                        <th>Kode</th>
                        <td><?= html_escape($produk['produk_kode']) ?></td>
                    </tr>
                    <tr>
                        <th>Nama</th>
                        <td><?= html_escape($produk['produk_name']) ?></td>
                    </tr>
                    <tr>
                        <th>Kategori</th>
                        <td><?= html_escape($produk['kategori_name']) ?></td>
                    </tr>
                    <tr>
                        <th>Harga</th>
                        <td><?= rupiah($produk['produk_harga']) ?></td>
                    </tr>
                    <tr>
                        <th>Stok</th>
                        <td><?= html_escape($produk['produk_stok']) ?></td>
                    </tr>
                    <tr>
                        <th>Kondisi</th>
                        <td><?= html_escape(ucfirst($produk['produk_kondisi'])) ?></td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            <?= $produk['produk_status'] ? 'Dijual' : 'Tidak dijual' ?>
                        </td>
                    </tr>
                </table>

                <div class="mt-3">
                    <h5>Deskripsi</h5>
                    <div><?= $produk['produk_deskripsi'] ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="card-footer">
        <a href="<?= site_url('produk') ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <a href="<?= site_url('produk/edit/' . $produk['produk_id']) ?>" class="btn btn-warning">
            <i class="bi bi-pencil-square"></i> Ubah
        </a>
    </div>
</div>
