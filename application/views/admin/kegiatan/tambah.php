<div class="row">
  <div class="col-md-8">
    <div class="card card-primary">
      <div class="card-header">
        <h3 class="card-title">Form Tambah Kegiatan</h3>
      </div>
      <!-- /.card-header -->
      <!-- form start -->
      <form method="POST" enctype="multipart/form-data" action="<?php echo base_url('admin/kegiatan/tambah'); ?>">
        <div class="card-body">
          <div class="form-group">
            <label for="nama_kegiatan">Nama Kegiatan *</label>
            <input type="text" class="form-control" id="nama_kegiatan" name="nama_kegiatan" placeholder="Masukkan nama kegiatan" required value="<?php echo set_value('nama_kegiatan'); ?>">
          </div>
          
          <div class="form-group">
            <label for="tanggal">Tanggal Kegiatan *</label>
            <input type="datetime-local" class="form-control" id="tanggal" name="tanggal" required value="<?php echo set_value('tanggal'); ?>">
          </div>
          
          <div class="form-group">
            <label for="lokasi">Lokasi</label>
            <input type="text" class="form-control" id="lokasi" name="lokasi" placeholder="Tempat pelaksanaan kegiatan" value="<?php echo set_value('lokasi'); ?>">
          </div>
          
          <div class="form-group">
            <label for="deskripsi">Deskripsi Kegiatan</label>
            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="5" placeholder="Jelaskan detail kegiatan..."><?php echo set_value('deskripsi'); ?></textarea>
          </div>
          
          <div class="form-group">
            <label for="foto">Foto Kegiatan</label>
            <div class="custom-file">
              <input type="file" class="custom-file-input" id="foto" name="foto" accept="image/*">
              <label class="custom-file-label" for="foto">Pilih file foto</label>
            </div>
            <small class="form-text text-muted">Format: JPG, PNG, GIF. Maksimal 2MB</small>
            
            <div id="image-preview" class="mt-2 text-center" style="display: none;">
              <img id="preview" src="#" alt="Preview" class="img-fluid" style="max-height: 200px; border: 1px solid #ddd; padding: 5px; border-radius: 5px;">
            </div>
          </div>
        </div>
        <!-- /.card-body -->

        <div class="card-footer">
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Simpan Kegiatan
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
        <h3 class="card-title">Petunjuk Pengisian</h3>
      </div>
      <div class="card-body">
        <div class="callout callout-info">
          <h5><i class="icon fas fa-info"></i> Informasi</h5>
          <ul class="mb-0">
            <li>Isi data dengan benar dan lengkap</li>
            <li>Field bertanda * wajib diisi</li>
            <li>Foto kegiatan opsional</li>
            <li>Pastikan tanggal sudah benar</li>
          </ul>
        </div>
        
        <div class="callout callout-warning">
          <h5><i class="icon fas fa-warning"></i> Perhatian</h5>
          <p class="mb-0">Pastikan foto yang diupload relevan dengan kegiatan dan berkualitas baik.</p>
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
    fileLabel.textContent = 'Pilih file foto';
    imagePreview.style.display = 'none';
  }
});

// Set min date to today for datetime input
document.addEventListener('DOMContentLoaded', function() {
  const now = new Date();
  const localDateTime = now.toISOString().slice(0, 16);
  document.getElementById('tanggal').min = localDateTime;
  document.getElementById('tanggal').value = localDateTime;
});
</script>