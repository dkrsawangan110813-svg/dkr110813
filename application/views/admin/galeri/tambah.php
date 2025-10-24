<div class="row">
    <div class="col-md-8">
        <div class="box box-primary">
            <div class="box-header with-border">
            </div>
            <!-- /.box-header -->
            <!-- form start -->
            <form method="POST" enctype="multipart/form-data" id="galeriForm">
                <div class="box-body">
                    <div class="form-group">
                        <label for="judul">Judul Galeri *</label>
                        <input type="text" class="form-control" id="judul" name="judul" placeholder="Masukkan judul galeri (contoh: Kegiatan Bakti Sosial 2024)" required>
                        <small class="help-block">Judul untuk kumpulan foto ini</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="deskripsi">Deskripsi Galeri</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" placeholder="Deskripsi singkat tentang galeri foto..."></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="foto">File Foto *</label>
                        <div class="input-group">
                            <input type="file" id="foto" name="foto[]" multiple accept="image/*" required class="form-control">
                            <span class="input-group-btn">
                                <button type="button" class="btn btn-info" onclick="document.getElementById('foto').click()">
                                    <i class="fa fa-folder-open"></i> Pilih File
                                </button>
                            </span>
                        </div>
                        <p class="help-block">Format: JPG, JPEG, PNG, GIF. Maksimal 2MB per foto. Bisa pilih multiple file</p>
                        
                        <!-- File List Preview -->
                        <div id="file-list" class="mt-2" style="display: none;">
                            <h5>File yang dipilih:</h5>
                            <ul id="file-names" class="list-group"></ul>
                        </div>
                        
                        <!-- Image Previews dengan Pilihan Thumbnail -->
                        <div id="image-previews" class="row mt-2" style="display: none;">
                            <div class="col-md-12">
                                <div class="callout callout-info">
                                    <h5><i class="fa fa-star"></i> Pilih Thumbnail</h5>
                                    <p class="mb-1">Klik foto yang ingin dijadikan thumbnail galeri (akan ditandai dengan bintang)</p>
                                    <small class="text-muted">Thumbnail akan ditampilkan di halaman list galeri</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Hidden input untuk menyimpan thumbnail yang dipilih -->
                    <input type="hidden" id="selected_thumbnail" name="selected_thumbnail" value="">
                </div>
                <!-- /.box-body -->

                <div class="box-footer">
                    <button type="submit" class="btn btn-primary" id="submitBtn">
                        <i class="fa fa-upload"></i> Buat Galeri
                    </button>
                    <a href="<?php echo base_url('admin/galeri'); ?>" class="btn btn-default">
                        <i class="fa fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
        <!-- /.box -->
    </div>
    
    <div class="col-md-4">
        <div class="box box-info">
            <div class="box-header with-border">
                <h3 class="box-title">Petunjuk Upload</h3>
            </div>
            <div class="box-body">
                <div class="callout callout-info">
                    <h4><i class="icon fa fa-info"></i> Informasi</h4>
                    <ul>
                        <li>Format file: JPG, JPEG, PNG, GIF</li>
                        <li>Ukuran maksimal: 2MB per foto</li>
                        <li>Bisa upload multiple file sekaligus</li>
                        <li>Pilih thumbnail yang paling representatif</li>
                        <li>Field bertanda * wajib diisi</li>
                    </ul>
                </div>
                
                <div class="callout callout-success">
                    <h4><i class="icon fa fa-lightbulb-o"></i> Tips Thumbnail</h4>
                    <ul>
                        <li>Pilih foto dengan komposisi terbaik</li>
                        <li>Foto landscape lebih baik untuk thumbnail</li>
                        <li>Pilih foto yang mewakili keseluruhan galeri</li>
                        <li>Bisa ganti thumbnail nanti melalui edit</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Multiple file upload functionality dengan pilihan thumbnail
document.getElementById('foto').addEventListener('change', function(e) {
    const files = e.target.files;
    const fileList = document.getElementById('file-list');
    const fileNames = document.getElementById('file-names');
    const imagePreviews = document.getElementById('image-previews');
    const selectedThumbnailInput = document.getElementById('selected_thumbnail');
    
    // Clear previous lists and previews
    fileNames.innerHTML = '';
    imagePreviews.innerHTML = '';
    selectedThumbnailInput.value = '';
    
    // Tambah header pilihan thumbnail
    const headerCol = document.createElement('div');
    headerCol.className = 'col-md-12';
    headerCol.innerHTML = `
        <div class="callout callout-info">
            <h5><i class="fa fa-star"></i> Pilih Thumbnail</h5>
            <p class="mb-1">Klik foto yang ingin dijadikan thumbnail galeri (akan ditandai dengan bintang)</p>
            <small class="text-muted">Thumbnail akan ditampilkan di halaman list galeri</small>
        </div>
    `;
    imagePreviews.appendChild(headerCol);
    
    if (files.length > 0) {
        fileList.style.display = 'block';
        imagePreviews.style.display = 'flex';
        
        let totalSize = 0;
        let hasInvalidFile = false;
        
        // Show file names and previews
        for (let i = 0; i < files.length; i++) {
            const file = files[i];
            totalSize += file.size;
            
            // Validate file size
            if (file.size > 2 * 1024 * 1024) {
                hasInvalidFile = true;
                alert(`File "${file.name}" terlalu besar! Maksimal 2MB.`);
                this.value = '';
                fileList.style.display = 'none';
                imagePreviews.style.display = 'none';
                return;
            }
            
            // Add to file list
            const listItem = document.createElement('li');
            listItem.className = 'list-group-item d-flex justify-content-between align-items-center';
            listItem.innerHTML = `
                ${file.name}
                <span class="badge badge-info">${(file.size / 1024 / 1024).toFixed(2)} MB</span>
            `;
            fileNames.appendChild(listItem);
            
            // Create image preview dengan pilihan thumbnail
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    const col = document.createElement('div');
                    col.className = 'col-md-4 mb-3';
                    col.innerHTML = `
                        <div class="card thumbnail-card" data-filename="${file.name}" style="cursor: pointer; border: 2px solid #ddd;">
                            <div class="card-header p-1 text-center" style="background: #f8f9fa;">
                                <small class="text-muted">${file.name}</small>
                            </div>
                            <img src="${e.target.result}" class="card-img-top" alt="Preview" style="height: 120px; object-fit: cover;">
                            <div class="card-body p-2 text-center">
                                <div class="thumbnail-indicator">
                                    <i class="fa fa-star text-muted"></i>
                                    <small class="text-muted">Klik untuk jadikan thumbnail</small>
                                </div>
                            </div>
                        </div>
                    `;
                    imagePreviews.appendChild(col);
                    
                    // Add click event untuk memilih thumbnail
                    col.querySelector('.thumbnail-card').addEventListener('click', function() {
                        // Reset semua card
                        document.querySelectorAll('.thumbnail-card').forEach(card => {
                            card.style.borderColor = '#ddd';
                            card.querySelector('.fa-star').className = 'fa fa-star text-muted';
                            card.querySelector('small').textContent = 'Klik untuk jadikan thumbnail';
                            card.querySelector('small').className = 'text-muted';
                        });
                        
                        // Set yang dipilih
                        this.style.borderColor = '#007bff';
                        this.querySelector('.fa-star').className = 'fa fa-star text-warning';
                        this.querySelector('small').textContent = 'Dipilih sebagai thumbnail';
                        this.querySelector('small').className = 'text-success';
                        
                        // Simpan nama file yang dipilih
                        selectedThumbnailInput.value = file.name;
                    });
                    
                    // Auto-select pertama sebagai thumbnail default
                    if (i === 0) {
                        col.querySelector('.thumbnail-card').click();
                    }
                }
                
                reader.readAsDataURL(file);
            }
        }
        
        // Show total files info
        const totalInfo = document.createElement('li');
        totalInfo.className = 'list-group-item list-group-item-success';
        totalInfo.innerHTML = `<strong>Total: ${files.length} file (${(totalSize / 1024 / 1024).toFixed(2)} MB)</strong>`;
        fileNames.appendChild(totalInfo);
        
    } else {
        fileList.style.display = 'none';
        imagePreviews.style.display = 'none';
    }
});

// Form validation
document.getElementById('galeriForm').addEventListener('submit', function(e) {
    const judul = document.getElementById('judul').value.trim();
    const files = document.getElementById('foto').files;
    const selectedThumbnail = document.getElementById('selected_thumbnail').value;
    const submitBtn = document.getElementById('submitBtn');
    
    if (judul.length < 3) {
        e.preventDefault();
        alert('Judul galeri harus minimal 3 karakter!');
        document.getElementById('judul').focus();
        return;
    }
    
    if (files.length === 0) {
        e.preventDefault();
        alert('Pilih minimal 1 foto!');
        document.getElementById('foto').focus();
        return;
    }
    
    if (!selectedThumbnail) {
        e.preventDefault();
        alert('Pilih thumbnail untuk galeri!');
        return;
    }
    
    // Validasi lainnya...
    
    // Disable button to prevent double submission
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Mengupload...';
});
</script>

<style>
.thumbnail-card:hover {
    border-color: #007bff !important;
}
.thumbnail-card.selected {
    border-color: #28a745 !important;
}
</style>