<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
  <?php foreach ($stats as $item): ?>
    <div class="col-lg-3 col-6">
      <div class="small-box <?= esc($item['bg']) ?>">
        <div class="inner">
          <h3><?= esc($item['value']) ?></h3>
          <p><?= esc($item['label']) ?></p>
        </div>
        <div class="icon">
          <i class="<?= esc($item['icon']) ?>"></i>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<div class="card">
  <div class="card-header">
    <h3 class="card-title">Ringkasan Proyek CodeIgniter 4 + AdminLTE</h3>
  </div>
  <div class="card-body">
    <p class="mb-2">Selamat datang di halaman <strong>Dashboard</strong> milik <strong>Aula Nailatul Khasna</strong> (NIM: <strong>25.230.0056</strong>).</p>
    <p class="mb-0">Layout utama dipecah ke dalam <code>header.php</code>, <code>topbar.php</code>, <code>sidebar.php</code>, <code>footer.php</code>, dan <code>main.php</code> menggunakan fitur View Layouts CodeIgniter 4.</p>
  </div>
</div>
<?= $this->endSection() ?>