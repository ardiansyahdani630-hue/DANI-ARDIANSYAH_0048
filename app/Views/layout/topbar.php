<nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button"><i class="bi bi-list"></i></a>
        </li>
        <li class="nav-item d-none d-md-block">
          <a href="<?= base_url('/'); ?>" class="nav-link">Home</a>
        </li>
      </ul>

      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a href="<?= base_url('profil'); ?>" class="nav-link fw-bold text-primary d-flex align-items-center gap-2">
            <img src="<?= base_url('assets/img/wpidani.jpeg'); ?>" class="rounded-circle shadow-sm" width="28" height="28" style="object-fit: cover;" alt="Foto User">
            <span>Dani Ardiansyah (25.230.0048)</span>
          </a>
        </li>
      </ul>
    </div>
  </nav>