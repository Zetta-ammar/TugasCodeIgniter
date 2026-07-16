<?= view('admin/partials/head') ?>
<?= view('admin/partials/side_nav') ?>

<h2 class="mb-4">Tambah Artikel Baru</h2>
<div class="card shadow-sm max-width-md">
    <div class="card-body">
        <?php if (isset($validation)): ?>
            <div class="alert alert-danger"><?= $validation->listErrors() ?></div>
        <?php endif; ?>

        <form action="<?= base_url('admin/article/create') ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="title" class="form-label">Judul Artikel</label>
                <input type="text" class="form-control" id="title" name="title" value="<?= old('title') ?>">
            </div>
            <div class="mb-3">
                <label for="content" class="form-label">Konten</label>
                <textarea class="form-control" id="content" name="content" rows="5"><?= old('content') ?></textarea>
            </div>
            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="draft" <?= old('status') == 'draft' ? 'selected' : '' ?>>Draft</option>
                    <option value="publish" <?= old('status') == 'publish' ? 'selected' : '' ?>>Publish</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Artikel</button>
            <a href="<?= base_url('admin/article') ?>" class="btn btn-light ms-2">Kembali</a>
        </form>
    </div>
</div>

<?= view('admin/partials/footer') ?>