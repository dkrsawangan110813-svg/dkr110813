<div class="row">
  <div class="col-md-8">
    <div class="card card-primary">
      <div class="card-header">
        <h3 class="card-title">Form Tulis Artikel</h3>
      </div>
      <!-- /.card-header -->
      <!-- form start -->
      <form method="POST" enctype="multipart/form-data" id="artikelForm">
        <div class="card-body">
          <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-danger">
              <?php echo $this->session->flashdata('error'); ?>
            </div>
          <?php endif; ?>
          
          <div class="form-group">
            <label for="judul">Judul Artikel *</label>
            <input type="text" class="form-control" id="judul" name="judul" placeholder="Masukkan judul yang menarik" required value="<?php echo set_value('judul'); ?>">
            <small class="form-text text-muted">Minimal 5 karakter</small>
          </div>
          
          <div class="form-group">
            <label for="isi">Isi Artikel *</label>
            <textarea class="form-control" id="isi" name="isi" rows="15" placeholder="Tulis konten artikel di sini..." required><?php echo set_value('isi'); ?></textarea>
            <small class="form-text text-muted">Minimal 10 karakter</small>
          </div>
          
          <div class="form-group">
            <label for="thumbnail">Thumbnail Artikel (Opsional)</label>
            <div class="custom-file">
              <input type="file" class="custom-file-input" id="thumbnail" name="thumbnail" accept="image/*">
              <label class="custom-file-label" for="thumbnail">Pilih file thumbnail</label>
            </div>
            <small class="form-text text-muted">Format: JPG, PNG, GIF. Maksimal 2MB. Rekomendasi: 800x400px</small>
            
            <div id="image-preview" class="mt-2 text-center" style="display: none;">
              <img id="preview" src="#" alt="Preview" class="img-fluid" style="max-height: 200px; border: 1px solid #ddd; padding: 5px; border-radius: 5px;">
            </div>
          </div>
        </div>
        <!-- /.card-body -->

        <div class="card-footer">
          <button type="submit" class="btn btn-primary" id="submitBtn">
            <i class="fas fa-paper-plane"></i> Publikasikan Artikel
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
        <h3 class="card-title">Tips Menulis</h3>
      </div>
      <div class="card-body">
        <div class="callout callout-info">
          <h5><i class="icon fas fa-info"></i> Struktur Bagus</h5>
          <ul class="mb-0">
            <li>Judul yang menarik</li>
            <li>Pembuka yang kuat</li>
            <li>Isi terstruktur</li>
            <li>Kesimpulan jelas</li>
          </ul>
        </div>
        
        <div class="callout callout-success">
          <h5><i class="icon fas fa-lightbulb"></i> Format Teks</h5>
          <ul class="mb-0">
            <li><strong>**Tebal**</strong> untuk penekanan</li>
            <li><em>*Miring*</em> untuk istilah</li>
            <li>Paragraf pendek</li>
            <li>Gunakan list bullet</li>
          </ul>
        </div>
      </div>
    </div>

    <div class="card card-warning">
      <div class="card-header">
        <h3 class="card-title">Panduan Cepat</h3>
      </div>
      <div class="card-body">
        <p><strong>Contoh Judul:</strong></p>
        <ul>
          <li>Kegiatan Bakti Sosial DKR Sawangan</li>
          <li>Pentingnya Pendidikan Karakter</li>
          <li>Jadwal Kegiatan Bulan Ini</li>
        </ul>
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
  // Konfigurasi upload image (akan kita buat method-nya di controller)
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
      fileLabel.textContent = 'Pilih file thumbnail';
      return;
    }
    
    const reader = new FileReader();
    
    reader.onload = function(e) {
      preview.src = e.target.result;
      imagePreview.style.display = 'block';
    }
    
    reader.readAsDataURL(file);
  } else {
    fileLabel.textContent = 'Pilih file thumbnail';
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