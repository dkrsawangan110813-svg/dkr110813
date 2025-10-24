<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Daftar Pengurus DKR Sawangan</h3>
        <div class="card-tools">
          <a href="<?php echo base_url('admin/pengurus/tambah'); ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Pengurus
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
              <th width="15%">Foto</th>
              <th>Nama & Jabatan</th>
              <th width="15%">Kontak</th>
              <th width="10%">Status</th>
              <th width="15%">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; foreach($pengurus as $item): ?>
            <tr>
              <td><?php echo $no++; ?></td>
              <td class="text-center">
                <?php if($item->foto): ?>
                  <img src="<?php echo base_url('uploads/pengurus/' . $item->foto); ?>" 
                       alt="<?php echo $item->nama; ?>" 
                       class="img-circle elevation-2" 
                       style="width: 80px; height: 80px; object-fit: cover;">
                <?php else: ?>
                  <img src="https://via.placeholder.com/80x80/007bff/ffffff?text=User" 
                       alt="Default" 
                       class="img-circle elevation-2" 
                       style="width: 80px; height: 80px; object-fit: cover;">
                <?php endif; ?>
              </td>
              <td>
                <strong><?php echo $item->nama; ?></strong><br>
                <small class="text-muted"><?php echo $item->jabatan; ?></small><br>
                <span class="badge badge-info"><?php echo $item->bidang; ?></span>
              </td>
              <td>
                <?php if($item->telepon): ?>
                  <i class="fas fa-phone"></i> <?php echo $item->telepon; ?><br>
                <?php endif; ?>
                <?php if($item->email): ?>
                  <i class="fas fa-envelope"></i> <?php echo $item->email; ?>
                <?php endif; ?>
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
                  <a href="<?php echo base_url('admin/pengurus/edit/' . $item->id); ?>" 
                     class="btn btn-warning btn-sm" 
                     title="Edit">
                    <i class="fas fa-edit"></i>
                  </a>
                  <a href="<?php echo base_url('admin/pengurus/hapus/' . $item->id); ?>" 
                     class="btn btn-danger btn-sm" 
                     title="Hapus"
                     onclick="return confirm('Yakin menghapus pengurus ini?')">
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