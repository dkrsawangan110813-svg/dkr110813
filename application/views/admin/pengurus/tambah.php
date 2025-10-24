<div class="row">
    <div class="col-md-8">
        <div class="box box-primary">
            <div class="box-header with-border">
            </div>
            <!-- /.box-header -->
            <!-- form start -->
            <form method="POST" enctype="multipart/form-data">
                <div class="box-body">
                    <div class="form-group">
                        <label for="nama">Nama Lengkap *</label>
                        <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama lengkap" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="jabatan">Jabatan *</label>
                                <input type="text" class="form-control" id="jabatan" name="jabatan" placeholder="Contoh: Ketua, Sekretaris" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="bidang">Bidang *</label>
                                <input type="text" class="form-control" id="bidang" name="bidang" placeholder="Contoh: Pimpinan, Administrasi" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="telepon">Nomor Telepon</label>
                                <input type="text" class="form-control" id="telepon" name="telepon" placeholder="Contoh: 081234567890">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="Contoh: nama@email.com">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="urutan">Urutan Tampil</label>
                        <input type="number" class="form-control" id="urutan" name="urutan" value="0" min="0">
                        <small class="text-muted">Angka kecil akan ditampilkan lebih dulu</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="bio">Biografi Singkat</label>
                        <textarea class="form-control" id="bio" name="bio" rows="4" placeholder="Deskripsi singkat tentang pengurus..."></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="foto">Foto Profil</label>
                        <input type="file" id="foto" name="foto" accept="image/*">
                        <p class="help-block">Format: JPG, PNG, GIF. Maksimal 2MB. Rekomendasi: 400x400px</p>
                        
                        <div id="image-preview" style="margin-top: 10px; display: none;">
                            <img id="preview" src="#" alt="Preview" style="max-width: 200px; max-height: 200px; border: 1px solid #ddd; padding: 5px;">
                        </div>
                    </div>
                </div>
                <!-- /.box-body -->

                <div class="box-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-save"></i> Simpan Data
                    </button>
                    <a href="<?php echo base_url('admin/pengurus'); ?>" class="btn btn-default">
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
                <h3 class="box-title">Petunjuk Pengisian</h3>
            </div>
            <div class="box-body">
                <div class="callout callout-info">
                    <h4><i class="icon fa fa-info"></i> Informasi</h4>
                    <ul>
                        <li>Isi data dengan benar dan lengkap</li>
                        <li>Field bertanda * wajib diisi</li>
                        <li>Foto profil opsional</li>
                        <li>Urutan untuk mengatur tampilan di website</li>
                    </ul>
                </div>
                
                <div class="callout callout-warning">
                    <h4><i class="icon fa fa-warning"></i> Perhatian</h4>
                    <p>Pastikan foto yang diupload jelas dan profesional. Ukuran disarankan 400x400 pixel.</p>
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
    
    if (file) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            imagePreview.style.display = 'block';
        }
        
        reader.readAsDataURL(file);
    } else {
        imagePreview.style.display = 'none';
    }
});
</script>