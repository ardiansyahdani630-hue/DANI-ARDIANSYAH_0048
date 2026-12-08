<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
      <a href="<?= base_url('/'); ?>" class="brand-link">
        <img src="<?= base_url('assets/img/AdminLTELogo.png'); ?>" alt="Logo" class="brand-image opacity-75 shadow">
        <span class="brand-text fw-light">CI4 Admin 0048</span>
      </a>
    </div>

    <div class="sidebar-wrapper">
      <nav class="mt-2">
        <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu">
          <li class="nav-item">
            <a href="<?= base_url('/'); ?>" class="nav-link <?= ($activeMenu ?? '') === 'dashboard' ? 'active' : ''; ?>">
              <i class="nav-icon bi bi-speedometer"></i>
              <p>Dashboard</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?= base_url('profil'); ?>" class="nav-link <?= ($activeMenu ?? '') === 'profil' ? 'active' : ''; ?>">
              <i class="nav-icon bi bi-person-fill"></i>
              <p>Profil Mahasiswa</p>
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </aside>