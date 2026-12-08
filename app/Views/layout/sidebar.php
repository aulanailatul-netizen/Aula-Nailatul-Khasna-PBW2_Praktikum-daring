<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="<?= base_url('/') ?>" class="brand-link">
      <span class="brand-text font-weight-bold ml-2">Sistem Akademik</span>
    </a>

    <div class="sidebar">
      <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
        <div class="image">
          <img src="<?= base_url('assets/dist/img/user2-160x160.jpg') ?>" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="<?= base_url('profil') ?>" class="d-block">Aula Nailatul Khasna</a>
        </div>
      </div>

      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <li class="nav-item">
            <a href="<?= base_url('/') ?>" class="nav-link <?= (service('uri')->getSegment(1) == '') ? 'active' : '' ?>">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>Dashboard</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?= base_url('profil') ?>" class="nav-link <?= (service('uri')->getSegment(1) == 'profil') ? 'active' : '' ?>">
              <i class="nav-icon fas fa-user-graduate"></i>
              <p>Profil Mahasiswa</p>
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </aside>