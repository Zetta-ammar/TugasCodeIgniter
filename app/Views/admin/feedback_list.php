<?= view('admin/partials/head') ?>
<?= view('admin/partials/side_nav') ?>

<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Feedback Pengguna</h2>
    </div>

    <div class="row">
        <!-- Tabel Menampilkan Feedback (Full Width) -->
        <div class="col-12">
            <div class="card shadow-sm border-0 align-middle">
                <div class="card-body p-0">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4 py-3" style="width: 25%;">Pengirim</th>
                                <th class="py-3" style="width: 55%;">Pesan / Ulasan</th>
                                <th class="py-3" style="width: 20%;">Tanggal Masuk</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($feedbacks)): ?>
                                <tr>
                                    <td colspan="3" class="text-center py-5 text-muted">
                                        <i class="fs-4 d-block mb-2">📥</i>
                                        Belum ada feedback yang masuk dari pembaca.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($feedbacks as $fb): ?>
                                <tr>
                                    <td class="ps-4 py-3">
                                        <strong class="text-dark d-block"><?= esc($fb['name']) ?></strong>
                                        <span class="text-muted small"><?= esc($fb['email']) ?></span>
                                    </td>
                                    <td class="text-secondary py-3 text-wrap" style="max-width: 400px; white-space: pre-line;"><?= esc($fb['message']) ?></td>
                                    <td class="text-muted small py-3"><?= date('d M Y, H:i', strtotime($fb['created_at'])) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?= view('admin/partials/footer') ?>