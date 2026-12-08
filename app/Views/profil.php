<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
  <div class="col-md-4">
    <div class="card card-primary card-outline">
      <div class="card-body box-profile">
        <div class="text-center">
          <img class="profile-user-img img-fluid img-circle"
               src="<?= base_url('assets/dist/img/user2-160x160.jpg') ?>"
               alt="Foto Profil Mahasiswa">
        </div>
        <h3 class="profile-username text-center"><?= esc($mahasiswa['nama']) ?></h3>
        <p class="text-muted text-center">NIM: <?= esc($mahasiswa['nim']) ?></p>
        <ul class="list-group list-group-unbordered mb-3">
          <li class="list-group-item">
            <b>Program Studi</b> <span class="float-right"><?= esc($mahasiswa['prodi']) ?></span>
          </li>
          <li class="list-group-item">
            <b>Angkatan</b> <span class="float-right"><?= esc($mahasiswa['angkatan']) ?></span>
          </li>
          <li class="list-group-item">
            <b>Status</b> <span class="float-right badge badge-success"><?= esc($mahasiswa['status']) ?></span>
          </li>
        </ul>
      </div>
    </div>
  </div>

  <div class="col-md-8">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Biodata &amp; Informasi Akademik</h3>
      </div>
      <div class="card-body">
        <table class="table table-bordered">
          <tr>
            <th style="width: 200px;">Nama Lengkap</th>
            <td><?= esc($mahasiswa['nama']) ?></td>
          </tr>
          <tr>
            <th>NIM</th>
            <td><?= esc($mahasiswa['nim']) ?></td>
          </tr>
          <tr>
            <th>Program Studi</th>
            <td><?= esc($mahasiswa['prodi']) ?></td>
          </tr>
          <tr>
            <th>Angkatan</th>
            <td><?= esc($mahasiswa['angkatan']) ?></td>
          </tr>
          <tr>
            <th>Email Kampus</th>
            <td><?= esc($mahasiswa['email']) ?></td>
          </tr>
        </table>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>