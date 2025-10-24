<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Daftar Artikel & Berita</h3>
        <div class="card-tools">
          <a href="<?php echo base_url('admin/artikel/tambah'); ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Artikel
          </a>
        </div>
      </div>
      <!-- /.card-header -->
      <div class="card-body">
        <?php if($this->session->flashdata('success')): ?>
          <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            <h5><i class="icon fas fa-check"></i> Berhasil!</h5>
            <?php echo $this->session->flashdata('success'); ?>
          </div>
        <?php endif; ?>
        
        <?php if($this->session->flashdata('error')): ?>
          <div class="alert alert-danger alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            <h5><i class="icon fas fa-ban"></i> Error!</h5>
            <?php echo $this->session->flashdata('error'); ?>
          </div>
        <?php endif; ?>
        
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th width="5%">#</th>
              <th width="15%">Thumbnail</th>
              <th>Judul Artikel</th>
              <th width="10%">Penulis</th>
              <th width="10%">Dibaca</th>
              <th width="10%">Status</th>
              <th width="15%">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; foreach($artikel as $item): ?>
            <tr>
              <td><?php echo $no++; ?></td>
              <td class="text-center">
                <?php if($item->thumbnail): ?>
                  <img src="<?php echo base_url('uploads/artikel/' . $item->thumbnail); ?>" 
                       alt="<?php echo $item->judul; ?>" 
                       class="elevation-1" 
                       style="width: 80px; height: 60px; object-fit: cover; border-radius: 5px;">
                <?php else: ?>
                  <div class="bg-info text-center rounded" style="width: 80px; height: 60px; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                    <i class="fas fa-newspaper text-white"></i>
                  </div>
                <?php endif; ?>
              </td>
              <td>
                <strong><?php echo $item->judul; ?></strong><br>
                <small class="text-muted"><?php echo date('d M Y H:i', strtotime($item->created_at)); ?></small><br>
                <small class="text-primary"><?php echo $item->slug; ?></small>
              </td>
              <td><?php echo $item->penulis; ?></td>
              <td class="text-center">
                <span class="badge bg-info"><?php echo $item->views; ?>x</span>
              </td>
              <td class="text-center">
                <?php if($item->is_active): ?>
                  <span class="badge badge-success">Aktif</span>
                <?php else: ?>
                  <span class="badge badge-danger">Nonaktif</span>
                <?php endif; ?>
              </td>
              <td class="text-center">
                <div class="btn-group">
                  <a href="<?php echo base_url('artikel/' . $item->slug); ?>" 
                     target="_blank"
                     class="btn btn-info btn-sm" 
                     title="Lihat">
                    <i class="fas fa-eye"></i>
                  </a>
                  <a href="<?php echo base_url('admin/artikel/edit/' . $item->id); ?>" 
                     class="btn btn-warning btn-sm" 
                     title="Edit">
                    <i class="fas fa-edit"></i>
                  </a>
                  <a href="<?php echo base_url('admin/artikel/toggle_status/' . $item->id); ?>" 
                     class="btn btn-secondary btn-sm" 
                     title="<?php echo $item->is_active ? 'Nonaktifkan' : 'Aktifkan'; ?>">
                    <i class="fas fa-power-off"></i>
                  </a>
                  <a href="<?php echo base_url('admin/artikel/hapus/' . $item->id); ?>" 
                     class="btn btn-danger btn-sm" 
                     title="Hapus"
                     onclick="return confirm('Yakin menghapus artikel ini?')">
                    <i class="fas fa-trash"></i>
                  </a>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <!-- /.card-body -->
    </div>
    <!-- /.card -->
  </div>
  <!-- /.col -->
</div>
<!-- /.row -->