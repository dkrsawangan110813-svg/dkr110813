<div class="row">
  <div class="col-md-8">
    <div class="card card-primary">
      <div class="card-header">
        <h3 class="card-title">Form Edit Foto Galeri</h3>
      </div>
      <!-- /.card-header -->
      <!-- form start -->
      <form method="POST" enctype="multipart/form-data" action="<?php echo base_url('admin/galeri/edit/' . $galeri->id); ?>">
        <div class="card-body">
          <div class="form-group">
            <label for="judul">Judul Foto *</label>
            <input type="text" class="form-control" id="judul" name="judul" placeholder="Masukkan judul foto" required value="<?php echo htmlspecialchars($galeri->judul); ?>">
          </div>
          
          <div class="form-group">
            <label for="deskripsi">Deskripsi Foto</label>
            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" placeholder="Deskripsi singkat tentang foto..."><?php echo htmlspecialchars($galeri->deskripsi); ?></textarea>
          </div>
          
          <div class="form-group">
            <label for="foto">File Foto</label>
            <div class="custom-file">
              <input type="file" class="custom-file-input" id="foto" name="foto" accept="image/*">
              <label class="custom-file-label" for="foto">Pilih file foto baru (opsional)</label>
            </div>
            <small class="form-text text-muted">Format: JPG, JPEG, PNG, GIF. Maksimal 2MB</small>
            
            <!-- Current Photo -->
            <?php if($galeri->file_name): ?>
              <div class="mt-2">
                <p class="mb-1">Foto Saat Ini:</p>
                <img src="<?php echo base_url('uploads/gallery/' . $galeri->file_name); ?>" 
                     alt="<?php echo htmlspecialchars($galeri->judul); ?>" 
                     class="img-fluid rounded" 
                     style="max-height: 300px; border: 1px solid #ddd; padding: 5px;">
                <div class="mt-1">
                  <small class="text-muted">
                    Ukuran: <?php echo round($galeri->file_size / 1024, 1); ?> KB | 
                    Format: <?php echo $galeri->file_type; ?>
                  </small>
                </div>
                <small class="form-text text-muted">Kosongkan jika tidak ingin mengganti foto</small>
              </div>
            <?php endif; ?>
            
            <!-- New Photo Preview -->
            <div id="image-preview" class="mt-2 text-center" style="display: none;">
              <p class="mb-1">Preview Foto Baru:</p>
              <img id="preview" src="#" alt="Preview" class="img-fluid" style="max-height: 300px; border: 1px solid #ddd; padding: 5px; border-radius: 5px;">
            </div>
          </div>

          <div class="form-group">
            <div class="custom-control custom-switch">
              <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" <?php echo $galeri->is_active ? 'checked' : ''; ?>>
              <label class="custom-control-label" for="is_active">Status Aktif</label>
            </div>
          </div>
        </div>
        <!-- /.card-body -->

        <div class="card-footer">
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Update Foto
          </button>
          <a href="<?php echo base_url('admin/galeri'); ?>" class="btn btn-default">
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
        <h3 class="card-title">Informasi Foto</h3>
      </div>
      <div class="card-body">
        <div class="callout callout-info">
          <h5><i class="icon fas fa-info"></i> Detail File</h5>
          <ul class="list-unstyled mb-0">
            <li><small>Nama File: <strong><?php echo $galeri->file_name; ?></strong></small></li>
            <li><small>Ukuran: <strong><?php echo round($galeri->file_size / 1024, 1); ?> KB</strong></small></li>
            <li><small>Format: <strong><?php echo $galeri->file_type; ?></strong></small></li>
            <li><small>Path: <strong><?php echo $galeri->file_path; ?></strong></small></li>
          </ul>
        </div>

        <div class="callout callout-warning">
          <h5><i class="icon fas fa-warning"></i> Perhatian</h5>
          <p class="mb-0">Mengganti foto akan menghapus foto lama secara permanen.</p>
        </div>

        <div class="mt-3">
          <h6>Informasi Sistem:</h6>
          <ul class="list-unstyled">
            <li><small>ID: <strong><?php echo $galeri->id; ?></strong></small></li>
            <li><small>Dibuat: <?php echo date('d M Y H:i', strtotime($galeri->created_at)); ?></small></li>
            <li><small>Diupdate: <?php echo date('d M Y H:i', strtotime($galeri->updated_at)); ?></small></li>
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