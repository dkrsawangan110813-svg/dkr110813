<!-- Small boxes (Stat box) -->
<div class="row">
  <div class="col-lg-3 col-6">
    <!-- small box -->
    <div class="small-box bg-info">
      <div class="inner">
        <h3><?php echo $total_pengurus; ?></h3>
        <p>Total Pengurus</p>
      </div>
      <div class="icon">
        <i class="fas fa-users"></i>
      </div>
      <a href="<?php echo base_url('admin/pengurus'); ?>" class="small-box-footer">
        More info <i class="fas fa-arrow-circle-right"></i>
      </a>
    </div>
  </div>
  <!-- ./col -->
  
  <div class="col-lg-3 col-6">
    <!-- small box -->
    <div class="small-box bg-success">
      <div class="inner">
        <h3><?php echo $total_galeri; ?></h3>
        <p>Foto Galeri</p>
      </div>
      <div class="icon">
        <i class="fas fa-images"></i>
      </div>
      <a href="<?php echo base_url('admin/galeri'); ?>" class="small-box-footer">
        More info <i class="fas fa-arrow-circle-right"></i>
      </a>
    </div>
  </div>
  <!-- ./col -->
  
  <div class="col-lg-3 col-6">
    <!-- small box -->
    <div class="small-box bg-warning">
      <div class="inner">
        <h3><?php echo $total_kegiatan; ?></h3>
        <p>Kegiatan</p>
      </div>
      <div class="icon">
        <i class="fas fa-calendar-alt"></i>
      </div>
      <a href="<?php echo base_url('admin/kegiatan'); ?>" class="small-box-footer">
        More info <i class="fas fa-arrow-circle-right"></i>
      </a>
    </div>
  </div>
  <!-- ./col -->
  
  <div class="col-lg-3 col-6">
    <!-- small box -->
    <div class="small-box bg-danger">
      <div class="inner">
        <h3><?php echo $total_artikel; ?></h3>
        <p>Artikel</p>
      </div>
      <div class="icon">
        <i class="fas fa-newspaper"></i>
      </div>
      <a href="<?php echo base_url('admin/artikel'); ?>" class="small-box-footer">
        More info <i class="fas fa-arrow-circle-right"></i>
      </a>
    </div>
  </div>
  <!-- ./col -->
</div>
<!-- /.row -->

<div class="row">
  <!-- Left col -->
  <div class="col-md-8">
    <!-- TABLE: LATEST ARTIKEL -->
    <div class="card card-info">
      <div class="card-header">
        <h3 class="card-title">Artikel Terbaru</h3>
        <div class="card-tools">
          <button type="button" class="btn btn-tool" data-card-widget="collapse">
            <i class="fas fa-minus"></i>
          </button>
        </div>
      </div>
      <!-- /.card-header -->
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-striped m-0">
            <thead>
              <tr>
                <th>Judul Artikel</th>
                <th>Penulis</th>
                <th>Tanggal</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach($recent_artikel as $artikel): ?>
              <tr>
                <td>
                  <a href="<?php echo base_url('artikel/' . $artikel->slug); ?>" target="_blank">
                    <?php 
                    if (strlen($artikel->judul) > 40) {
                      echo substr($artikel->judul, 0, 40) . '...';
                    } else {
                      echo $artikel->judul;
                    }
                    ?>
                  </a>
                </td>
                <td><?php echo $artikel->penulis; ?></td>
                <td><?php echo date('d M Y', strtotime($artikel->created_at)); ?></td>
                <td>
                  <?php if($artikel->is_active): ?>
                    <span class="badge badge-success">Aktif</span>
                  <?php else: ?>
                    <span class="badge badge-danger">Nonaktif</span>
                  <?php endif; ?>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <!-- /.table-responsive -->
      </div>
      <!-- /.card-body -->
      <div class="card-footer clearfix">
        <a href="<?php echo base_url('admin/artikel/tambah'); ?>" class="btn btn-sm btn-info float-left">Tulis Artikel Baru</a>
        <a href="<?php echo base_url('admin/artikel'); ?>" class="btn btn-sm btn-secondary float-right">Lihat Semua Artikel</a>
      </div>
      <!-- /.card-footer -->
    </div>
    <!-- /.card -->
  </div>
  <!-- /.col -->

  <div class="col-md-4">
    <!-- KEGIATAN MENDAHANG -->
    <div class="card card-primary">
      <div class="card-header">
        <h3 class="card-title">Kegiatan Mendatang</h3>
        <div class="card-tools">
          <button type="button" class="btn btn-tool" data-card-widget="collapse">
            <i class="fas fa-minus"></i>
          </button>
        </div>
      </div>
      <!-- /.card-header -->
      <div class="card-body p-0">
        <ul class="products-list product-list-in-card pl-2 pr-2">
          <?php foreach($upcoming_kegiatan as $kegiatan): ?>
          <li class="item">
            <div class="product-img">
              <i class="fas fa-calendar-check fa-2x text-primary"></i>
            </div>
            <div class="product-info">
              <a href="javascript:void(0)" class="product-title">
                <?php 
                if (strlen($kegiatan->nama_kegiatan) > 30) {
                  echo substr($kegiatan->nama_kegiatan, 0, 30) . '...';
                } else {
                  echo $kegiatan->nama_kegiatan;
                }
                ?>
                <span class="badge badge-info float-right">
                  <?php echo date('d M', strtotime($kegiatan->tanggal)); ?>
                </span>
              </a>
              <span class="product-description">
                <?php echo $kegiatan->lokasi; ?>
              </span>
            </div>
          </li>
          <!-- /.item -->
          <?php endforeach; ?>
        </ul>
      </div>
      <!-- /.card-body -->
      <div class="card-footer text-center">
        <a href="<?php echo base_url('admin/kegiatan'); ?>" class="uppercase">Lihat Semua Kegiatan</a>
      </div>
      <!-- /.card-footer -->
    </div>
    <!-- /.card -->
  </div>
  <!-- /.col -->
</div>
<!-- /.row -->

<!-- Info Box -->
<div class="row">
  <div class="col-md-12">
    <div class="card card-default">
      <div class="card-header">
        <h3 class="card-title">Informasi Sistem</h3>
      </div>
      <!-- /.card-header -->
      <div class="card-body">
        <div class="alert alert-info alert-dismissible">
          <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
          <h5><i class="icon fas fa-info"></i> Selamat Datang!</h5>
          Hai <strong><?php echo $this->session->userdata('nama_lengkap'); ?></strong>, selamat datang di sistem administrasi DKR Sawangan. 
          Anda login sebagai <strong><?php echo ucfirst($this->session->userdata('role')); ?></strong>.
        </div>
        
        <div class="row">
          <div class="col-md-6">
            <div class="callout callout-info">
              <h5>Tips Penggunaan</h5>
              <ul>
                <li>Gunakan menu sidebar untuk navigasi</li>
                <li>Pastikan data yang diinput valid</li>
                <li>Upload foto dengan ukuran yang sesuai</li>
                <li>Backup database secara berkala</li>
              </ul>
            </div>
          </div>
          <div class="col-md-6">
            <div class="callout callout-success">
              <h5>Fitur Terbaru</h5>
              <ul>
                <li>Manajemen pengurus lengkap</li>
                <li>Upload multiple foto galeri</li>
                <li>Editor artikel sederhana</li>
                <li>System role-based permission</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
      <!-- /.card-body -->
    </div>
  </div>
</div>