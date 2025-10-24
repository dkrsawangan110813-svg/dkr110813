<!-- Main content -->
<main class="content px-3 py-4">
  <div class="container-fluid">
    <div class="row mb-3">
      <div class="col-md-6">
      </div>
      <div class="col-md-6 text-end">
        <ol class="breadcrumb float-sm-end mb-0">
        </ol>
      </div>
    </div>

    <div class="row g-4">
      <!-- Kolom Kiri -->
      <div class="col-lg-6 col-md-12">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-header bg-primary text-white fw-semibold">
            Informasi Umum
          </div>
          <div class="card-body">
            <form action="<?= base_url('admin/pengaturan/update_umum') ?>" method="post" enctype="multipart/form-data">
              <div class="mb-3">
                <label class="form-label fw-semibold">Nama Website</label>
                <input type="text" name="nama_website" class="form-control" value="<?= $pengaturan->nama_website ?? '' ?>" required>
              </div>

              <div class="mb-3">
                <label class="form-label fw-semibold">Deskripsi Website</label>
                <textarea name="deskripsi" class="form-control" rows="3"><?= $pengaturan->deskripsi ?? '' ?></textarea>
              </div>

              <div class="mb-3">
                <label class="form-label fw-semibold">Visi</label>
                <input type="text" name="visi" class="form-control" value="<?= $pengaturan->visi ?? '' ?>" required>
              </div>

              <div class="mb-3">
                <label class="form-label fw-semibold">Misi</label>
                <textarea name="misi" class="form-control" rows="3"><?= $pengaturan->misi ?? '' ?></textarea>
              </div>

              <div class="mb-3">
                <label class="form-label fw-semibold">Logo Website</label>
                <input type="file" name="logo" class="form-control">
                <?php if (!empty($pengaturan->logo)) : ?>
                  <img src="<?= base_url('uploads/logo/' . $pengaturan->logo) ?>" alt="Logo" class="mt-2" width="80">
                <?php endif; ?>
                <small class="text-muted">Disarankan ukuran rasio 1:1 (maks. 2MB)</small>
              </div>

              <button type="submit" class="btn btn-primary w-100 fw-semibold">
                <i class="fas fa-save me-1"></i> Simpan Perubahan
              </button>
            </form>
          </div>
        </div>
      </div>

      <!-- Kolom Kanan -->
      <div class="col-lg-6 col-md-12">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-header bg-info text-white fw-semibold">
            Kontak & Sosial Media
          </div>
          <div class="card-body">
            <form action="<?= base_url('admin/pengaturan/update_kontak') ?>" method="post">
              <div class="mb-3">
                <label class="form-label fw-semibold">Email Kontak</label>
                <input type="email" name="email" class="form-control" value="<?= $pengaturan->email ?? '' ?>">
              </div>

              <div class="mb-3">
                <label class="form-label fw-semibold">Link WhatsApp</label>
                <input type="text" name="wa" class="form-control" value="<?= $pengaturan->wa ?? 'https://wa.me/62' ?>">
              </div>

              <div class="mb-3">
                <label class="form-label fw-semibold">Link Instagram</label>
                <input type="text" name="instagram" class="form-control" value="<?= $pengaturan->instagram ?? '' ?>">
              </div>

              <div class="mb-3">
                <label class="form-label fw-semibold">Link Facebook</label>
                <input type="text" name="facebook" class="form-control" value="<?= $pengaturan->facebook ?? '' ?>" placeholder="https://facebook.com/username">
              </div>

              <button type="submit" class="btn btn-info w-100 fw-semibold text-white">
                <i class="fas fa-save me-1"></i> Simpan Kontak
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
