<div class="row">
  <div class="col-md-8">
    <div class="card card-primary">
      <div class="card-header">
        <h3 class="card-title">Form Edit Pengurus</h3>
      </div>
      <!-- /.card-header -->
      <!-- form start -->
      <form method="POST" enctype="multipart/form-data" action="<?php echo base_url('admin/pengurus/edit/' . $pengurus->id); ?>">
        <div class="card-body">
          <div class="form-group">
            <label for="nama">Nama Lengkap *</label>
            <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama lengkap" required value="<?php echo htmlspecialchars($pengurus->nama); ?>">
          </div>
          
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="jabatan">Jabatan *</label>
                <input type="text" class="form-control" id="jabatan" name="jabatan" placeholder="Contoh: Ketua, Sekretaris" required value="<?php echo htmlspecialchars($pengurus->jabatan); ?>">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label for="bidang">Bidang *</label>
                <input type="text" class="form-control" id="bidang" name="bidang" placeholder="Contoh: Pimpinan, Administrasi" required value="<?php echo htmlspecialchars($pengurus->bidang); ?>">
              </div>
            </div>
          </div>
          
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="telepon">Nomor Telepon</label>
                <input type="text" class="form-control" id="telepon" name="telepon" placeholder="Contoh: 081234567890" value="<?php echo htmlspecialchars($pengurus->telepon); ?>">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Contoh: nama@email.com" value="<?php echo htmlspecialchars($pengurus->email); ?>">
              </div>
            </div>
          </div>
          
          <div class="form-group">
            <label for="urutan">Urutan Tampil</label>
            <input type="number" class="form-control" id="urutan" name="urutan" value="<?php echo $pengurus->urutan; ?>" min="0">
            <small class="text-muted">Angka kecil akan ditampilkan lebih dulu</small>
          </div>
          
          <div class="form-group">
            <label for="bio">Biografi Singkat</label>
            <textarea class="form-control" id="bio" name="bio" rows="4" placeholder="Deskripsi singkat tentang pengurus..."><?php echo htmlspecialchars($pengurus->bio); ?></textarea>
          </div>
          
          <div class="form-group">
            <label for="foto">Foto Profil</label>
            <div class="custom-file">
              <input type="file" class="custom-file-input" id="foto" name="foto" accept="image/*">
              <label class="custom-file-label" for="foto">Pilih file foto baru (opsional)</label>
            </div>
            <small class="form-text text-muted">Format: JPG, PNG, GIF. Maksimal 2MB. Rekomendasi: 400x400px</small>
            
            <!-- Current Photo -->
            <?php if($pengurus->foto): ?>
              <div class="mt-2">
                <p class="mb-1">Foto Saat Ini:</p>
                <img src="<?php echo base_url('uploads/pengurus/' . $pengurus->foto); ?>" 
                     alt="<?php echo htmlspecialchars($pengurus->nama); ?>" 
                     class="img-fluid rounded" 
                     style="max-height: 200px; border: 1px solid #ddd; padding: 5px;">
                <small class="form-text text-muted">Kosongkan jika tidak ingin mengganti foto</small>
              </div>
            <?php else: ?>
              <div class="mt-2">
                <p class="mb-1 text-muted">Belum ada foto profil</p>
              </div>
            <?php endif; ?>
            
            <!-- New Photo Preview -->
            <div id="image-preview" class="mt-2 text-center" style="display: none;">
              <p class="mb-1">Preview Foto Baru:</p>
              <img id="preview" src="#" alt="Preview" class="img-fluid" style="max-height: 200px; border: 1px solid #ddd; padding: 5px; border-radius: 5px;">
            </div>
          </div>

          <div class="form-group">
            <div class="custom-control custom-switch">
              <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" <?php echo $pengurus->is_active ? 'checked' : ''; ?>>
              <label class="custom-control-label" for="is_active">Status Aktif</label>
            </div>
          </div>
        </div>
        <!-- /.card-body -->

        <div class="card-footer">
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Update Data
          </button>
          <a href="<?php echo base_url('admin/pengurus'); ?>" class="btn btn-default">
            <i class="fas fa-arrow-left"></i> Kembali
          </a>
        </div>
      </form>
    </div>
    <!-- /.card -->
  </div>
  
  <div class="col-md-4">
    <div class="card card-info">
      <div class="card-header">
        <h3 class="card-title">Informasi Edit</h3>
      </div>
      <div class="card-body">
        <div class="callout callout-info">
          <h5><i class="icon fas fa-info"></i> Petunjuk</h5>
          <ul class="mb-0">
            <li>Field bertanda * wajib diisi</li>
            <li>Foto profil opsional untuk diubah</li>
            <li>Urutan untuk mengatur tampilan di website</li>
            <li>Nonaktifkan status untuk menyembunyikan dari website</li>
          </ul>
        </div>
        
        <div class="callout callout-warning">
          <h5><i class="icon fas fa-warning"></i> Perhatian</h5>
          <p class="mb-0">Pastikan data yang diupdate sudah benar dan valid.</p>
        </div>

        <div class="mt-3">
          <h6>Informasi Sistem:</h6>
          <ul class="list-unstyled">
            <li><small>ID: <strong><?php echo $pengurus->id; ?></strong></small></li>
            <li><small>Dibuat: <?php echo date('d M Y H:i', strtotime($pengurus->created_at)); ?></small></li>
            <li><small>Diupdate: <?php echo date('d M Y H:i', strtotime($pengurus->updated_at)); ?></small></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
// Image preview functionality
document.getElementById('foto').addEventListener('change', function(e) {
  const file = e.target.files[0];
  const preview = document.getElementById('preview');
  const imagePreview = document.getElementById('image-preview');
  const fileLabel = document.querySelector('.custom-file-label');
  
  if (file) {
    fileLabel.textContent = file.name;
    
    const reader = new FileReader();
    
    reader.onload = function(e) {
      preview.src = e.target.result;
      imagePreview.style.display = 'block';
    }
    
    reader.readAsDataURL(file);
  } else {
    fileLabel.textContent = 'Pilih file foto baru (opsional)';
    imagePreview.style.display = 'none';
  }
});
</script>