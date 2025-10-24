<div class="row">
  <div class="col-md-8">
    <div class="card card-primary">
      <div class="card-header">
        <h3 class="card-title">Form Edit Kegiatan</h3>
      </div>
      <!-- /.card-header -->
      <!-- form start -->
      <form method="POST" enctype="multipart/form-data" action="<?php echo base_url('admin/kegiatan/edit/' . $kegiatan->id); ?>">
        <div class="card-body">
          <div class="form-group">
            <label for="nama_kegiatan">Nama Kegiatan *</label>
            <input type="text" class="form-control" id="nama_kegiatan" name="nama_kegiatan" placeholder="Masukkan nama kegiatan" required value="<?php echo htmlspecialchars($kegiatan->nama_kegiatan); ?>">
          </div>
          
          <div class="form-group">
            <label for="tanggal">Tanggal Kegiatan *</label>
            <input type="datetime-local" class="form-control" id="tanggal" name="tanggal" required value="<?php echo date('Y-m-d\TH:i', strtotime($kegiatan->tanggal)); ?>">
          </div>
          
          <div class="form-group">
            <label for="lokasi">Lokasi</label>
            <input type="text" class="form-control" id="lokasi" name="lokasi" placeholder="Tempat pelaksanaan kegiatan" value="<?php echo htmlspecialchars($kegiatan->lokasi); ?>">
          </div>
          
          <div class="form-group">
            <label for="deskripsi">Deskripsi Kegiatan</label>
            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="5" placeholder="Jelaskan detail kegiatan..."><?php echo htmlspecialchars($kegiatan->deskripsi); ?></textarea>
          </div>
          
          <div class="form-group">
            <label for="foto">Foto Kegiatan</label>
            <div class="custom-file">
              <input type="file" class="custom-file-input" id="foto" name="foto" accept="image/*">
              <label class="custom-file-label" for="foto">Pilih file foto baru (opsional)</label>
            </div>
            <small class="form-text text-muted">Format: JPG, PNG, GIF. Maksimal 2MB</small>
            
            <!-- Current Photo -->
            <?php if($kegiatan->foto): ?>
              <div class="mt-2">
                <p class="mb-1">Foto Saat Ini:</p>
                <img src="<?php echo base_url('uploads/kegiatan/' . $kegiatan->foto); ?>" 
                     alt="<?php echo htmlspecialchars($kegiatan->nama_kegiatan); ?>" 
                     class="img-fluid rounded" 
                     style="max-height: 200px; border: 1px solid #ddd; padding: 5px;">
                <small class="form-text text-muted">Kosongkan jika tidak ingin mengganti foto</small>
              </div>
            <?php else: ?>
              <div class="mt-2">
                <p class="mb-1 text-muted">Belum ada foto kegiatan</p>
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
              <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" <?php echo $kegiatan->is_active ? 'checked' : ''; ?>>
              <label class="custom-control-label" for="is_active">Status Aktif</label>
            </div>
          </div>
        </div>
        <!-- /.card-body -->

        <div class="card-footer">
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Update Kegiatan
          </button>
          <a href="<?php echo base_url('admin/kegiatan'); ?>" class="btn btn-default">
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
        <h3 class="card-title">Informasi Kegiatan</h3>
      </div>
      <div class="card-body">
        <div class="callout callout-info">
          <h5><i class="icon fas fa-info"></i> Status</h5>
          <p class="mb-1">
            <?php 
            $now = time();
            $event_time = strtotime($kegiatan->tanggal);
            if ($event_time > $now) {
              echo '<span class="badge badge-success">Akan Datang</span>';
            } else {
              echo '<span class="badge badge-secondary">Selesai</span>';
            }
            ?>
          </p>
          <p class="mb-0 small">Waktu tersisa: 
            <?php
            if ($event_time > $now) {
              $diff = $event_time - $now;
              $days = floor($diff / (60 * 60 * 24));
              $hours = floor(($diff % (60 * 60 * 24)) / (60 * 60));
              echo "$days hari $hours jam";
            } else {
              echo "Kegiatan telah selesai";
            }
            ?>
          </p>
        </div>

        <div class="callout callout-warning">
          <h5><i class="icon fas fa-warning"></i> Perhatian</h5>
          <p class="mb-0">Pastikan tanggal dan waktu kegiatan sudah benar.</p>
        </div>

        <div class="mt-3">
          <h6>Informasi Sistem:</h6>
          <ul class="list-unstyled">
            <li><small>ID: <strong><?php echo $kegiatan->id; ?></strong></small></li>
            <li><small>Slug: <strong><?php echo $kegiatan->slug; ?></strong></small></li>
            <li><small>Dibuat: <?php echo date('d M Y H:i', strtotime($kegiatan->created_at)); ?></small></li>
            <li><small>Diupdate: <?php echo date('d M Y H:i', strtotime($kegiatan->updated_at)); ?></small></li>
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