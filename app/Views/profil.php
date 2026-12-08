<?= $this->extend('layout/main'); ?>

<?= $this->section('content'); ?>
<div class="row">
  <div class="col-md-4 mb-3">
    <div class="card card-primary card-outline">
      <div class="card-body text-center">
        <img class="rounded-circle mb-3 shadow-sm" width="110" height="110" style="object-fit: cover;"
     src="<?= base_url('assets/img/wpidani.jpeg'); ?>"
     alt="Foto Profil">
        <h4 class="mb-1"><?= esc($mahasiswa['nama']); ?></h4>
        <p class="text-muted mb-3"><?= esc($mahasiswa['prodi']); ?></p>
        <ul class="list-group list-group-flush text-start">
          <li class="list-group-item d-flex justify-content-between">
            <strong>NIM</strong> <span><?= esc($mahasiswa['nim']); ?></span>
          </li>
          <li class="list-group-item d-flex justify-content-between">
            <strong>Kelas</strong> <span><?= esc($mahasiswa['kelas']); ?></span>
          </li>
          <li class="list-group-item d-flex justify-content-between">
            <strong>Semester</strong> <span><?= esc($mahasiswa['semester']); ?></span>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-center">
            <strong>Status</strong> <span class="badge text-bg-success"><?= esc($mahasiswa['status']); ?></span>
          </li>
        </ul>
      </div>
    </div>
  </div>

  <div class="col-md-8">
    <div class="card card-primary">
      <div class="card-header">
        <h3 class="card-title">Detail Informasi Mahasiswa</h3>
      </div>
      <div class="card-body">
        <table class="table table-bordered">
          <tr>
            <th style="width: 30%;">Nama Lengkap</th>
            <td><?= esc($mahasiswa['nama']); ?></td>
          </tr>
          <tr>
            <th>NIM</th>
            <td><?= esc($mahasiswa['nim']); ?></td>
          </tr>
          <tr>
            <th>Fakultas</th>
            <td><?= esc($mahasiswa['fakultas']); ?></td>
          </tr>
          <tr>
            <th>Program Studi</th>
            <td><?= esc($mahasiswa['prodi']); ?></td>
          </tr>
          <tr>
            <th>Kelas</th>
            <td><?= esc($mahasiswa['kelas']); ?></td>
          </tr>
          <tr>
            <th>Semester</th>
            <td><?= esc($mahasiswa['semester']); ?></td>
          </tr>
          <tr>
            <th>Mata Kuliah</th>
            <td><span class="badge text-bg-primary"><?= esc($mahasiswa['matkul']); ?></span></td>
          </tr>
          <tr>
            <th>Kampus</th>
            <td><?= esc($mahasiswa['kampus']); ?></td>
          </tr>
          <tr>
            <th>Status Mahasiswa</th>
            <td><span class="badge text-bg-success"><i class="bi bi-check-circle me-1"></i><?= esc($mahasiswa['status']); ?></span></td>
          </tr>
        </table>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection(); ?>