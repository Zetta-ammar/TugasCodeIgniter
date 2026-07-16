<?= view('admin/partials/head') ?>
<?= view('admin/partials/side_nav') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Daftar Artikel</h2>
    <a href="<?= base_url('admin/article/create') ?>" class="btn btn-primary">Tambah Artikel Baru</a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th style="width: 80px;" class="ps-3">ID</th>
                    <th>Judul Artikel</th>
                    <th>Status</th>
                    <th>Tanggal Dibuat</th>
                    <th style="width: 180px;" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($articles)): ?>
                    <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada artikel.</td></tr>
                <?php else: ?>
                    <?php foreach($articles as $art): ?>
                    <tr>
                        <td class="ps-3"><?= $art['id'] ?></td>
                        <td><strong><?= esc($art['title']) ?></strong></td>
                        <td>
                            <span class="badge bg-<?= $art['status'] === 'publish' ? 'success' : 'secondary' ?>">
                                <?= ucfirst($art['status']) ?>
                            </span>
                        </td>
                        <td><?= $art['created_at'] ?></td>
                        <td class="text-center">
                            <a href="<?= base_url('admin/article/edit/'.$art['id']) ?>" class="btn btn-sm btn-warning">Edit</a>
                            <button onclick="confirmDelete('<?= base_url('admin/article/delete/'.$art['id']) ?>')" class="btn btn-sm btn-danger">Hapus</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= view('admin/partials/footer') ?>