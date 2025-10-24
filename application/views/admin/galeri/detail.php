<div class="row">
    <div class="col-md-12">
        <div class="box box-primary">
            <div class="box-header with-border">
                <div class="box-tools">
                    <a href="<?php echo base_url('admin/galeri'); ?>" class="btn btn-default btn-sm">
                        <i class="fa fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="box-body">
                <?php if($galeri->deskripsi): ?>
                <div class="callout callout-info">
                    <p><strong>Deskripsi:</strong> <?php echo $galeri->deskripsi; ?></p>
                </div>
                <?php endif; ?>
                
                <!-- Info Thumbnail Current -->
                <div class="callout callout-warning">
                    <h5><i class="fa fa-star"></i> Thumbnail Saat Ini</h5>
                    <?php if($galeri->thumbnail): ?>
                        <div class="d-flex align-items-center">
                            <img src="<?php echo base_url('uploads/gallery/' . $galeri->thumbnail); ?>" 
                                 alt="Current Thumbnail" 
                                 style="width: 60px; height: 60px; object-fit: cover; border: 2px solid #ffc107; border-radius: 5px; margin-right: 10px;"
                                 onerror="this.src='<?php echo base_url('assets/img/no-image.jpg'); ?>'">
                            <div>
                                <strong>File: <?php echo $galeri->thumbnail; ?></strong><br>
                                <small class="text-muted">Thumbnail ini yang ditampilkan di list galeri</small>
                            </div>
                        </div>
                    <?php else: ?>
                        <p class="mb-0 text-danger"><i class="fa fa-exclamation-triangle"></i> Belum ada thumbnail yang dipilih</p>
                    <?php endif; ?>
                </div>
                
                <div class="row">
                    <?php if(empty($fotos)): ?>
                        <div class="col-md-12">
                            <div class="alert alert-warning text-center">
                                <i class="fa fa-exclamation-triangle"></i> Belum ada foto dalam galeri ini.
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach($fotos as $foto): ?>
                        <div class="col-md-3 mb-4">
                            <div class="card <?php echo ($galeri->thumbnail == $foto->file_name) ? 'border-warning' : ''; ?>">
                                <img src="<?php echo base_url('uploads/gallery/' . $foto->file_name); ?>" 
                                     class="card-img-top" 
                                     alt="<?php echo $galeri->judul; ?>" 
                                     style="height: 200px; object-fit: cover;"
                                     onerror="this.src='<?php echo base_url('assets/img/no-image.jpg'); ?>'">
                                <div class="card-body text-center">
                                    <small class="text-muted d-block">
                                        <?php 
                                        $file_path = FCPATH . 'uploads/gallery/' . $foto->file_name;
                                        if (file_exists($file_path)) {
                                            echo round($foto->file_size / 1024, 2) . ' KB';
                                        } else {
                                            echo '<span class="text-danger">File tidak ditemukan</span>';
                                        }
                                        ?>
                                    </small>
                                    <small class="text-muted d-block">
                                        <?php echo date('d M Y', strtotime($foto->created_at)); ?>
                                    </small>
                                    
                                    <!-- Thumbnail Indicator -->
                                    <?php if($galeri->thumbnail == $foto->file_name): ?>
                                        <div class="mt-1">
                                            <span class="badge bg-warning text-dark">
                                                <i class="fa fa-star"></i> Thumbnail Aktif
                                            </span>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="btn-group mt-1" role="group">
                                        <button type="button" class="btn btn-success btn-xs" 
                                                onclick="setThumbnail(<?php echo $galeri->id; ?>, <?php echo $foto->id; ?>)"
                                                <?php echo ($galeri->thumbnail == $foto->file_name) ? 'disabled' : ''; ?>>
                                            <i class="fa fa-star"></i> Jadikan Thumbnail
                                        </button>
                                        <button type="button" class="btn btn-danger btn-xs" 
                                                onclick="hapusFoto(<?php echo $foto->id; ?>)">
                                            <i class="fa fa-trash"></i> Hapus
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            <div class="box-footer">
                <small class="text-muted">
                    Galeri dibuat: <?php echo date('d M Y H:i', strtotime($galeri->created_at)); ?>
                    <?php if($galeri->updated_at != $galeri->created_at): ?>
                        | Terakhir diupdate: <?php echo date('d M Y H:i', strtotime($galeri->updated_at)); ?>
                    <?php endif; ?>
                </small>
            </div>
        </div>
    </div>
</div>

<script>
function hapusFoto(foto_id) {
    if (confirm('Apakah Anda yakin ingin menghapus foto ini?')) {
        window.location.href = '<?php echo base_url('admin/galeri/hapus_foto/'); ?>' + foto_id;
    }
}

function setThumbnail(galeri_id, foto_id) {
    if (confirm('Jadikan foto ini sebagai thumbnail galeri?\nThumbnail akan ditampilkan di halaman list galeri.')) {
        window.location.href = '<?php echo base_url('admin/galeri/set_thumbnail/'); ?>' + galeri_id + '/' + foto_id;
    }
}
</script>

<style>
.card.border-warning {
    border: 2px solid #ffc107 !important;
}
</style>