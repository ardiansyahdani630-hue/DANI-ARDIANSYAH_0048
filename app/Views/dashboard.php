<?= $this->extend('layout/main'); ?>

<?= $this->section('content'); ?>

<!-- Banner Sambutan -->
<div class="card border-0 shadow-sm mb-4 text-white" style="background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 65%, #084298 100%);">
  <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center">
    <div>
      <span class="badge bg-light text-primary mb-2 px-3 py-1 rounded-pill fw-semibold">
        <i class="bi bi-mortarboard-fill me-1"></i> Fakultas Teknologi Informasi • Sistem Informasi
      </span>
      <h3 class="fw-bold mb-1">Selamat Datang, <?= esc($nama); ?>!</h3>
      <p class="mb-0 opacity-75">
        NIM: <strong><?= esc($nim); ?></strong> • Kelas <strong>3P51</strong> • Semester <strong>3 (Tiga)</strong> • Institut Widya Pratama (IWIMA)
      </p>
    </div>
    <div class="mt-3 mt-md-0">
      <a href="<?= base_url('profil'); ?>" class="btn btn-light text-primary fw-semibold shadow-sm">
        <i class="bi bi-person-badge me-1"></i> Lihat Profil Mahasiswa
      </a>
    </div>
  </div>
</div>

<!-- 4 Kartu Statistik -->
<div class="row">
  <div class="col-lg-3 col-6">
    <div class="small-box text-bg-info shadow-sm">
      <div class="inner">
        <h3>12</h3>
        <p>Mata Kuliah</p>
      </div>
      <i class="small-box-icon bi bi-book"></i>
    </div>
  </div>
  <div class="col-lg-3 col-6">
    <div class="small-box text-bg-success shadow-sm">
      <div class="inner">
        <h3>3.85</h3>
        <p>IPK Sementara</p>
      </div>
      <i class="small-box-icon bi bi-graph-up-arrow"></i>
    </div>
  </div>
  <div class="col-lg-3 col-6">
    <div class="small-box text-bg-warning shadow-sm">
      <div class="inner">
        <h3>4</h3>
        <p>Projek Selesai</p>
      </div>
      <i class="small-box-icon bi bi-code-slash"></i>
    </div>
  </div>
  <div class="col-lg-3 col-6">
    <div class="small-box text-bg-danger shadow-sm">
      <div class="inner">
        <h3>3</h3>
        <p>Semester Aktif</p>
      </div>
      <i class="small-box-icon bi bi-calendar-check"></i>
    </div>
  </div>
</div>

<!-- Kartu Penjelasan Projek & Informasi Praktikum -->
<div class="row">
  <div class="col-lg-8 mb-3">
    <div class="card shadow-sm h-100">
      <div class="card-header bg-transparent">
        <h3 class="card-title fw-bold mb-0">
          <i class="bi bi-laptop text-primary me-2"></i>Tentang Sistem Dashboard Akademik (CI4_Project_0048)
        </h3>
      </div>
      <div class="card-body">
        <p class="mb-2">
          Halo, <strong><?= esc($nama); ?></strong> (NIM: <strong><?= esc($nim); ?></strong>). Aplikasi web ini dibangun sebagai bagian dari praktikum mata kuliah <strong>Pemrograman Web 2</strong> dengan mengintegrasikan template dashboard admin responsif <strong>AdminLTE (Bootstrap 5)</strong> ke dalam arsitektur MVC <strong>CodeIgniter 4</strong>.
        </p>
        <p class="text-muted mb-0">
          Seluruh komponen antarmuka telah dipecah secara modular ke dalam direktori <code>app/Views/layout/</code> (<em>header, sidebar, topbar, footer,</em> dan <em>main</em>) serta dilengkapi konfigurasi <em>Clean URL</em> tanpa <code>index.php</code> untuk memudahkan navigasi antarhalaman.
        </p>
      </div>
    </div>
  </div>

  <div class="col-lg-4 mb-3">
    <div class="card shadow-sm h-100">
      <div class="card-header bg-transparent">
        <h3 class="card-title fw-bold mb-0">
          <i class="bi bi-check2-circle text-success me-2"></i>Spesifikasi Projek
        </h3>
      </div>
      <div class="card-body">
        <ul class="list-group list-group-flush">
          <li class="list-group-item d-flex justify-content-between px-0">
            <span class="text-muted">Mata Kuliah</span>
            <span class="fw-semibold">Pemrograman Web 2</span>
          </li>
          <li class="list-group-item d-flex justify-content-between px-0">
            <span class="text-muted">Framework</span>
            <span class="badge text-bg-primary">CodeIgniter 4</span>
          </li>
          <li class="list-group-item d-flex justify-content-between px-0">
            <span class="text-muted">Template UI</span>
            <span class="badge text-bg-info">AdminLTE v4</span>
          </li>
          <li class="list-group-item d-flex justify-content-between px-0">
            <span class="text-muted">Status Routing</span>
            <span class="badge text-bg-success">Clean URL Aktif</span>
          </li>
        </ul>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection(); ?>