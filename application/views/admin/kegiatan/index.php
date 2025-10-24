<div class="row">
  <div class="col-12">
    <a href="<?php echo base_url('admin/kegiatan/tambah'); ?>" class="btn btn-primary btn-sm mb-3">
        <i class="fas fa-plus"></i> Tambah Kegiatan
    </a>
    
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
    </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Kegiatan Mendatang</h3>
      </div>
      <div class="card-body">
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th width="5%">#</th>
              <th width="15%">Foto</th>
              <th>Nama Kegiatan</th>
              <th width="15%">Tanggal & Lokasi</th>
              <th width="10%">Status</th>
              <th width="15%">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($mendatang)): ?>
              <?php $no = 1; foreach($mendatang as $item): ?>
              <tr>
                <td><?php echo $no++; ?></td>
                <td class="text-center">
                  <?php if($item->foto): ?>
                    <img src="<?php echo base_url('uploads/kegiatan/' . $item->foto); ?>" 
                         alt="<?php echo $item->nama_kegiatan; ?>" 
                         class="elevation-2" 
                         style="width: 80px; height: 60px; object-fit: cover; border-radius: 5px;">
                  <?php else: ?>
                    <div class="bg-primary text-center rounded" style="width: 80px; height: 60px; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                      <i class="fas fa-calendar-alt text-white"></i>
                    </div>
                  <?php endif; ?>
                </td>
                <td>
                  <strong><?php echo $item->nama_kegiatan; ?></strong><br>
                  <small class="text-muted">
                    <?php 
                    if (strlen($item->deskripsi) > 100) {
                      echo substr($item->deskripsi, 0, 100) . '...';
                    } else {
                      echo $item->deskripsi;
                    }
                    ?>
                  </small>
                </td>
                <td>
                  <strong><?php echo date('d M Y H:i', strtotime($item->tanggal)); ?></strong><br>
                  <small class="text-muted"><?php echo $item->lokasi; ?></small><br>
                  <span class="badge badge-success">Akan Datang</span>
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
                    <a href="<?php echo base_url('admin/kegiatan/edit/' . $item->id); ?>" 
                       class="btn btn-warning btn-sm" 
                       title="Edit">
                      <i class="fas fa-edit"></i>
                    </a>
                    <a href="<?php echo base_url('admin/kegiatan/hapus/' . $item->id); ?>" 
                       class="btn btn-danger btn-sm" 
                       title="Hapus"
                       onclick="return confirm('Yakin menghapus kegiatan ini?')">
                      <i class="fas fa-trash"></i>
                    </a>
                  </div>
                </td>
              </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="6" class="text-center">Tidak ada kegiatan yang akan datang.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
      </div>
    </div>
  </div>
<div class="row mt-4"> <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Riwayat Kegiatan (Selesai)</h3>
      </div>
      <div class="card-body">
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th width="5%">#</th>
              <th width="15%">Foto</th>
              <th>Nama Kegiatan</th>
              <th width="15%">Tanggal & Lokasi</th>
              <th width="10%">Status</th>
              <th width="15%">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($terlaksana)): ?>
              <?php $no = 1; foreach($terlaksana as $item): ?>
              <tr>
                <td><?php echo $no++; ?></td>
                <td class="text-center">
                  <?php if($item->foto): ?>
                    <img src="<?php echo base_url('uploads/kegiatan/' . $item->foto); ?>" 
                         alt="<?php echo $item->nama_kegiatan; ?>" 
                         class="elevation-2" 
                         style="width: 80px; height: 60px; object-fit: cover; border-radius: 5px;">
                  <?php else: ?>
                    <div class="bg-primary text-center rounded" style="width: 80px; height: 60px; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                      <i class="fas fa-calendar-alt text-white"></i>
                    </div>
                  <?php endif; ?>
                </td>
                <td>
                  <strong><?php echo $item->nama_kegiatan; ?></strong><br>
                  <small class="text-muted">
                    <?php 
                    if (strlen($item->deskripsi) > 100) {
                      echo substr($item->deskripsi, 0, 100) . '...';
                    } else {
                      echo $item->deskripsi;
                    }
                    ?>
                  </small>
                </td>
                <td>
                  <strong><?php echo date('d M Y H:i', strtotime($item->tanggal)); ?></strong><br>
                  <small class="text-muted"><?php echo $item->lokasi; ?></small><br>
                  <span class="badge badge-secondary">Selesai</span>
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
                    <a href="<?php echo base_url('admin/kegiatan/edit/' . $item->id); ?>" 
                       class="btn btn-warning btn-sm" 
                       title="Edit">
                      <i class="fas fa-edit"></i>
                    </a>
                    <a href="<?php echo base_url('admin/kegiatan/hapus/' . $item->id); ?>" 
                       class="btn btn-danger btn-sm" 
                       title="Hapus"
                       onclick="return confirm('Yakin menghapus kegiatan ini?')">
                      <i class="fas fa-trash"></i>
                    </a>
                  </div>
                </td>
              </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="6" class="text-center">Tidak ada riwayat kegiatan.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
      </div>
    </div>
  </div>