<?= view('admin/partials/head') ?>
<?= view('admin/partials/side_nav') ?>

<h2 class="mb-4">Dashboard</h2>
<div class="row">
    <div class="col-md-6 col-lg-4 mb-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Total Artikel</h5>
                <p class="card-text display-4"><?= $total_articles ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4 mb-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Feedback Masuk</h5>
                <p class="card-text display-4"><?= $total_feedbacks ?></p>
            </div>
        </div>
    </div>
</div>

<?= view('admin/partials/footer') ?>