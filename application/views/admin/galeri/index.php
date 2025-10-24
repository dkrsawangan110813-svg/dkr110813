<div class="row">
    <div class="col-xs-12">
        <div class="box">
            <div class="box-header with-border">
                <div class="box-tools">
                    <a href="<?php echo base_url('admin/galeri/tambah'); ?>" class="btn btn-primary btn-sm">
                        <i class="fa fa-plus"></i> Tambah Galeri
                    </a>
                </div>
            </div>

            <div class="box-body">
                <!-- Notifikasi -->
                <?php if($this->session->flashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                        <h4><i class="icon fa fa-check"></i> Berhasil!</h4>
                        <?php echo $this->session->flashdata('success'); ?>
                    </div>
                <?php endif; ?>

                <?php if($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                        <h4><i class="icon fa fa-ban"></i> Error!</h4>
                        <?php echo $this->session->flashdata('error'); ?>
                    </div>
                <?php endif; ?>

                <!-- Jika data kosong -->
                <?php if(empty($galeri)): ?>
                    <div class="alert alert-info text-center">
                        <i class="fa fa-info-circle"></i> Belum ada galeri yang diunggah.
                    </div>
                <?php else: ?>

                <!-- Card Layout -->
                <div class="row">
                    <?php foreach($galeri as $item): ?>
                    <div class="col-md-4 col-sm-6">
                        <div class="card" style="border: 1px solid #ddd; border-radius: 8px; overflow: hidden; margin-bottom: 20px;">
                            
                            <?php if($item->thumbnail): ?>
                                <img src="<?php echo base_url('uploads/gallery/' . $item->thumbnail); ?>" 
                                    class="card-img-top" 
                                    alt="<?php echo $item->judul; ?>"
                                    style="height: 200px; width: 100%; object-fit: cover;"
                                    onerror="this.src='<?php echo base_url('assets/img/no-image.jpg'); ?>'">
                            <?php else: ?>
                                <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <i class="fa fa-image fa-3x text-muted"></i>
                                </div>
                            <?php endif; ?>
                            
                            <div class="card-body" style="padding: 15px;">
                                <h5 class="card-title" style="margin: 0 0 10px;">
                                    <?php echo $item->judul; ?>
                                </h5>
                                <?php if($item->deskripsi): ?>
                                    <p class="card-text text-muted" style="font-size: 13px;">
                                        <?php echo substr($item->deskripsi, 0, 100); ?>...
                                    </p>
                                <?php endif; ?>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">
                                        <i class="fa fa-images"></i> <?php echo $item->foto_count; ?> foto
                                    </small>
                                    <small class="text-muted">
                                        <?php echo date('d M Y', strtotime($item->created_at)); ?>
                                    </small>
                                </div>
                            </div>
                            
                            <div class="card-footer" style="padding: 10px 15px; background: #f9f9f9; border-top: 1px solid #eee;">
                                <a href="<?php echo base_url('admin/galeri/detail/' . $item->id); ?>" class="btn btn-info btn-sm">
                                    <i class="fa fa-eye"></i> Lihat
                                </a>
                                <button onclick="hapusGaleri(<?php echo $item->id; ?>)" class="btn btn-danger btn-sm">
                                    <i class="fa fa-trash"></i> Hapus
                                </button>
                            </div>

                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function hapusGaleri(id) {
    if (confirm('Apakah Anda yakin ingin menghapus galeri ini beserta semua fotonya?')) {
        window.location.href = '<?php echo base_url('admin/galeri/hapus/'); ?>' + id;
    }
}
</script>
