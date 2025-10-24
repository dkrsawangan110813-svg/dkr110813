<div class="row">
  <div class="col-md-8">
    <div class="card card-primary">
      <div class="card-header">
        <h3 class="card-title">Form Edit Artikel</h3>
      </div>
      <!-- /.card-header -->
      <!-- form start -->
      <form method="POST" enctype="multipart/form-data" action="<?php echo base_url('admin/artikel/edit/' . $artikel->id); ?>" id="artikelForm">
        <div class="card-body">
          <div class="form-group">
            <label for="judul">Judul Artikel *</label>
            <input type="text" class="form-control" id="judul" name="judul" placeholder="Masukkan judul yang menarik" required value="<?php echo htmlspecialchars($artikel->judul); ?>">
          </div>
          
          <div class="form-group">
            <label for="isi">Isi Artikel *</label>
            <textarea class="form-control" id="isi" name="isi" rows="15" placeholder="Tulis konten artikel di sini..." required><?php echo $artikel->isi; ?></textarea>
          </div>
          
          <div class="form-group">
            <label for="thumbnail">Thumbnail Artikel</label>
            <div class="custom-file">
              <input type="file" class="custom-file-input" id="thumbnail" name="thumbnail" accept="image/*">
              <label class="custom-file-label" for="thumbnail">Pilih file thumbnail baru (opsional)</label>
            </div>
            <small class="form-text text-muted">Format: JPG, PNG, GIF. Maksimal 2MB. Rekomendasi: 800x400px</small>
            
            <!-- Current Thumbnail -->
            <?php if($artikel->thumbnail): ?>
              <div class="mt-2">
                <p class="mb-1">Thumbnail Saat Ini:</p>
                <img src="<?php echo base_url('uploads/artikel/' . $artikel->thumbnail); ?>" 
                     alt="<?php echo htmlspecialchars($artikel->judul); ?>" 
                     class="img-fluid rounded" 
                     style="max-height: 200px; border: 1px solid #ddd; padding: 5px;">
                <small class="form-text text-muted">Kosongkan jika tidak ingin mengganti thumbnail</small>
              </div>
            <?php else: ?>
              <div class="mt-2">
                <p class="mb-1 text-muted">Belum ada thumbnail</p>
              </div>
            <?php endif; ?>
            
            <!-- New Thumbnail Preview -->
            <div id="image-preview" class="mt-2 text-center" style="display: none;">
              <p class="mb-1">Preview Thumbnail Baru:</p>
              <img id="preview" src="#" alt="Preview" class="img-fluid" style="max-height: 200px; border: 1px solid #ddd; padding: 5px; border-radius: 5px;">
            </div>
          </div>

          <div class="form-group">
            <div class="custom-control custom-switch">
              <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" <?php echo $artikel->is_active ? 'checked' : ''; ?>>
              <label class="custom-control-label" for="is_active">Status Aktif</label>
            </div>
          </div>
        </div>
        <!-- /.card-body -->

        <div class="card-footer">
          <button type="submit" class="btn btn-primary" id="submitBtn">
            <i class="fas fa-save"></i> Update Artikel
          </button>
          <a href="<?php echo base_url('admin/artikel'); ?>" class="btn btn-default">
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
        <h3 class="card-title">Informasi Artikel</h3>
      </div>
      <div class="card-body">
        <div class="callout callout-info">
          <h5><i class="icon fas fa-info"></i> Statistik</h5>
          <ul class="list-unstyled mb-0">
            <li><small>Dibaca: <strong><?php echo $artikel->views; ?> kali</strong></small></li>
            <li><small>Penulis: <strong><?php echo $artikel->penulis; ?></strong></small></li>
            <li><small>Status: 
              <?php if($artikel->is_active): ?>
                <span class="badge badge-success">Aktif</span>
              <?php else: ?>
                <span class="badge badge-danger">Nonaktif</span>
              <?php endif; ?>
            </small></li>
          </ul>
        </div>

        <div class="callout callout-success">
          <h5><i class="icon fas fa-lightbulb"></i> Tips Edit</h5>
          <ul class="mb-0">
            <li>Perbarui konten secara berkala</li>
            <li>Gunakan gambar yang relevan</li>
            <li>Periksa kembali sebelum publish</li>
          </ul>
        </div>

        <div class="mt-3">
          <h6>Informasi Sistem:</h6>
          <ul class="list-unstyled">
            <li><small>ID: <strong><?php echo $artikel->id; ?></strong></small></li>
            <li><small>Slug: <strong><?php echo $artikel->slug; ?></strong></small></li>
            <li><small>Dibuat: <?php echo date('d M Y H:i', strtotime($artikel->created_at)); ?></small></li>
            <li><small>Diupdate: <?php echo date('d M Y H:i', strtotime($artikel->updated_at)); ?></small></li>
          </ul>
        </div>

        <div class="mt-3">
          <a href="<?php echo base_url('artikel/' . $artikel->slug); ?>" target="_blank" class="btn btn-info btn-sm btn-block">
            <i class="fas fa-eye"></i> Lihat di Website
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Load CKEditor dari CDN -->
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>

<script>
// Inisialisasi CKEditor untuk textarea dengan id 'isi'
CKEDITOR.replace('isi', {
  toolbar: [
    { name: 'document', items: ['Source', '-', 'Preview', 'Print'] },
    { name: 'clipboard', items: ['Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo'] },
    { name: 'editing', items: ['Find', 'Replace', '-', 'SelectAll'] },
    '/',
    { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike', 'Subscript', 'Superscript', '-', 'RemoveFormat'] },
    { name: 'paragraph', items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock'] },
    { name: 'links', items: ['Link', 'Unlink'] },
    { name: 'insert', items: ['Image', 'Table', 'HorizontalRule', 'Smiley', 'SpecialChar'] },
    '/',
    { name: 'styles', items: ['Styles', 'Format', 'Font', 'FontSize'] },
    { name: 'colors', items: ['TextColor', 'BGColor'] },
    { name: 'tools', items: ['Maximize', 'ShowBlocks'] }
  ],
  height: 400,
  // Konfigurasi upload image
  filebrowserUploadUrl: '<?php echo base_url("admin/artikel/upload_image"); ?>',
  filebrowserUploadMethod: 'form',
  // Bahasa Indonesia
  language: 'id',
  // Remove unnecessary plugins
  removePlugins: 'elementspath',
  resize_enabled: true,
  // Auto format
  autoParagraph: true
});

// Image preview functionality untuk thumbnail
document.getElementById('thumbnail').addEventListener('change', function(e) {
  const file = e.target.files[0];
  const preview = document.getElementById('preview');
  const imagePreview = document.getElementById('image-preview');
  const fileLabel = document.querySelector('.custom-file-label');
  
  if (file) {
    fileLabel.textContent = file.name;
    
    // Validate file size
    if (file.size > 2 * 1024 * 1024) {
      alert('File terlalu besar! Maksimal 2MB.');
      this.value = '';
      fileLabel.textContent = 'Pilih file thumbnail baru (opsional)';
      return;
    }
    
    const reader = new FileReader();
    
    reader.onload = function(e) {
      preview.src = e.target.result;
      imagePreview.style.display = 'block';
    }
    
    reader.readAsDataURL(file);
  } else {
    fileLabel.textContent = 'Pilih file thumbnail baru (opsional)';
    imagePreview.style.display = 'none';
  }
});

// Form validation yang disesuaikan untuk CKEditor
document.getElementById('artikelForm').addEventListener('submit', function(e) {
  const judul = document.getElementById('judul').value.trim();
  const isi = CKEDITOR.instances.isi.getData().replace(/<[^>]*>/g, '').trim(); // Get plain text from CKEditor
  const submitBtn = document.getElementById('submitBtn');
  
  if (judul.length < 5) {
    e.preventDefault();
    alert('Judul harus minimal 5 karakter!');
    document.getElementById('judul').focus();
    return;
  }
  
  if (isi.length < 10) {
    e.preventDefault();
    alert('Isi artikel harus minimal 10 karakter!');
    CKEDITOR.instances.isi.focus();
    return;
  }
  
  // Disable button to prevent double submission
  submitBtn.disabled = true;
  submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
});

// Bootstrap file input label
document.querySelector('.custom-file-input').addEventListener('change', function(e) {
  var fileName = document.getElementById("thumbnail").files[0].name;
  var nextSibling = e.target.nextElementSibling;
  nextSibling.innerText = fileName;
});
</script>