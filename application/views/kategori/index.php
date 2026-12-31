<div class="card">
    <div class="card-header">
        <div class="d-flex align-items-center gap-3">
            <span class="icon-tile bg-primary-subtle"><i class="bi bi-tags"></i></span>
            <div>
                <h3 class="card-title">Daftar Kategori</h3>
                <p class="card-subtitle">Kelompokkan produk agar mudah dicari dan dikelola.</p>
            </div>
        </div>
        <div class="card-tools">
            <a href="<?= site_url('kategori/create') ?>" class="btn btn-primary btn-sm px-3">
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
                        <th>Nama</th>
                        <th>Keterangan</th>
                        <th>Jumlah Produk</th>
                        <th class="tanpa-urut">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($kategori as $key => $k) : ?>
                        <tr>
                            <td class="text-muted"><?= $key + 1 ?></td>
                            <td class="fw-semibold"><?= html_escape($k['kategori_name']) ?></td>
                            <td>
                                <?php if ($k['kategori_keterangan'] !== NULL && $k['kategori_keterangan'] !== '') : ?>
                                    <?= html_escape($k['kategori_keterangan']) ?>
                                <?php else : ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge-jumlah"><?= html_escape($k['jumlah_produk']) ?></span>
                            </td>
                            <td class="tanpa-urut">
                                <div class="aksi">
                                    <a href="<?= site_url('kategori/edit/' . $k['kategori_id']) ?>" class="btn btn-sm btn-warning" title="Ubah">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <?= form_open('kategori/delete/' . $k['kategori_id'], ['class' => 'd-inline form-hapus']) ?>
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
