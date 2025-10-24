<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo isset($title) ? $title : 'Admin DKR Sawangan'; ?></title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/css/adminlte.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="https://adminlte.io/themes/v3/dist/img/AdminLTELogo.png" alt="AdminLTELogo" height="60" width="60">
  </div>

  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="<?php echo base_url('admin/dashboard'); ?>" class="nav-link">Home</a>
      </li>
    </ul>

    <ul class="navbar-nav ml-auto">
      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
          <i class="far fa-bell"></i>
          <span class="badge badge-warning navbar-badge">15</span>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <span class="dropdown-item dropdown-header">15 Notifications</span>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item">
            <i class="fas fa-envelope mr-2"></i> 4 new messages
            <span class="float-right text-muted text-sm">3 mins</span>
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item">
            <i class="fas fa-users mr-2"></i> 8 friend requests
            <span class="float-right text-muted text-sm">12 hours</span>
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item">
            <i class="fas fa-file mr-2"></i> 3 new reports
            <span class="float-right text-muted text-sm">2 days</span>
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item dropdown-footer">See All Notifications</a>
        </div>
      </li>
      <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>
      <li class="nav-item dropdown user-menu">
        <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
          <img src="https://adminlte.io/themes/v3/dist/img/user2-160x160.jpg" class="user-image img-circle elevation-2" alt="User Image">
          <span class="d-none d-md-inline"><?php echo $this->session->userdata('nama_lengkap'); ?></span>
        </a>
        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <li class="user-header bg-primary">
            <img src="https://adminlte.io/themes/v3/dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
            <p>
              <?php echo $this->session->userdata('nama_lengkap'); ?>
              <small><?php echo ucfirst($this->session->userdata('role')); ?></small>
            </p>
          </li>
          <li class="user-footer">
            <a href="#" class="btn btn-default btn-flat">Profile</a>
            <a href="<?php echo base_url('auth/logout'); ?>" class="btn btn-default btn-flat float-right">Sign out</a>
          </li>
        </ul>
      </li>
    </ul>
  </nav>
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="<?php echo base_url('admin/dashboard'); ?>" class="brand-link">
      <img src="https://adminlte.io/themes/v3/dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light"><b>DKR</b> Sawangan</span>
    </a>

    <div class="sidebar">
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="https://adminlte.io/themes/v3/dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block"><?php echo $this->session->userdata('nama_lengkap'); ?></a>
          <small class="text-light"><?php echo ucfirst($this->session->userdata('role')); ?></small>
        </div>
      </div>

      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <li class="nav-header">NAVIGASI UTAMA</li>
          
          <li class="nav-item">
            <a href="<?php echo base_url('admin/dashboard'); ?>" class="nav-link <?php echo $this->uri->segment(2) == 'dashboard' ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>Dashboard</p>
            </a>
          </li>
          
          <li class="nav-item <?php echo $this->uri->segment(2) == 'pengurus' ? 'menu-open' : ''; ?>">
            <a href="#" class="nav-link <?php echo $this->uri->segment(2) == 'pengurus' ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-users"></i>
              <p>
                Pengurus
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?php echo base_url('admin/pengurus'); ?>" class="nav-link <?php echo $this->uri->segment(3) == '' ? 'active' : ''; ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Daftar Pengurus</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php echo base_url('admin/pengurus/tambah'); ?>" class="nav-link <?php echo $this->uri->segment(3) == 'tambah' ? 'active' : ''; ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Tambah Pengurus</p>
                </a>
              </li>
            </ul>
          </li>
          
          <li class="nav-item <?php echo $this->uri->segment(2) == 'galeri' ? 'menu-open' : ''; ?>">
            <a href="#" class="nav-link <?php echo $this->uri->segment(2) == 'galeri' ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-images"></i>
              <p>
                Galeri
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?php echo base_url('admin/galeri'); ?>" class="nav-link <?php echo $this->uri->segment(3) == '' ? 'active' : ''; ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Daftar Foto</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php echo base_url('admin/galeri/tambah'); ?>" class="nav-link <?php echo $this->uri->segment(3) == 'tambah' ? 'active' : ''; ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Upload Foto</p>
                </a>
              </li>
            </ul>
          </li>
          
          <li class="nav-item <?php echo $this->uri->segment(2) == 'kegiatan' ? 'menu-open' : ''; ?>">
            <a href="#" class="nav-link <?php echo $this->uri->segment(2) == 'kegiatan' ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-calendar-alt"></i>
              <p>
                Kegiatan
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?php echo base_url('admin/kegiatan'); ?>" class="nav-link <?php echo $this->uri->segment(3) == '' ? 'active' : ''; ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Daftar Kegiatan</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php echo base_url('admin/kegiatan/tambah'); ?>" class="nav-link <?php echo $this->uri->segment(3) == 'tambah' ? 'active' : ''; ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Tambah Kegiatan</p>
                </a>
              </li>
            </ul>
          </li>
          
          <li class="nav-item <?php echo $this->uri->segment(2) == 'artikel' ? 'menu-open' : ''; ?>">
            <a href="#" class="nav-link <?php echo $this->uri->segment(2) == 'artikel' ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-newspaper"></i>
              <p>
                Artikel
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?php echo base_url('admin/artikel'); ?>" class="nav-link <?php echo $this->uri->segment(3) == '' ? 'active' : ''; ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Daftar Artikel</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php echo base_url('admin/artikel/tambah'); ?>" class="nav-link <?php echo $this->uri->segment(3) == 'tambah' ? 'active' : ''; ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Tambah Artikel</p>
                </a>
              </li>
            </ul>
          </li>
          
          <li class="nav-item">
            <a href="<?php echo base_url('admin/pengaturan'); ?>" class="nav-link <?php echo $this->uri->segment(2) == 'pengaturan' ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-cogs"></i>
              <p>Pengaturan</p>
            </a>
          </li>

          <li class="nav-header">AKUN</li>
          
          <li class="nav-item">
            <a href="<?php echo base_url('auth/logout'); ?>" class="nav-link">
              <i class="nav-icon fas fa-sign-out-alt"></i>
              <p>Logout</p>
            </a>
          </li>
          
        </ul>
      </nav>
      </div>
    </aside>

  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0"><?php echo isset($page_title) ? $page_title : 'Dashboard'; ?></h1>
          </div><div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url('admin/dashboard'); ?>">Home</a></li>
              <?php if(isset($breadcrumb)): ?>
                <?php foreach($breadcrumb as $item): ?>
                  <li class="breadcrumb-item <?php echo isset($item['active']) && $item['active'] ? 'active' : ''; ?>">
                    <?php if(isset($item['url'])): ?>
                      <a href="<?php echo $item['url']; ?>"><?php echo $item['text']; ?></a>
                    <?php else: ?>
                      <?php echo $item['text']; ?>
                    <?php endif; ?>
                  </li>
                <?php endforeach; ?>
              <?php endif; ?>
            </ol>
          </div></div></div></div>
    <section class="content">
      <div class="container-fluid">
        <?php echo $content; ?>
      </div></section>
    </div>
  <footer class="main-footer">
    <strong>Copyright &copy; 2024 <a href="#">Dewan Kerja Ranting Sawangan</a>.</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
      <b>Version</b> 1.0.0
    </div>
  </footer>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/js/adminlte.min.js"></script>

<?php if(isset($scripts)): ?>
  <?php foreach($scripts as $script): ?>
    <script src="<?php echo $script; ?>"></script>
  <?php endforeach; ?>
<?php endif; ?>

<script>
// Initialize components
$(document).ready(function() {
  // Auto-hide alerts after 5 seconds
  setTimeout(function() {
    $('.alert').fadeOut('slow');
  }, 5000);
  
  // Enable tooltips
  $('[data-toggle="tooltip"]').tooltip();
});
</script>

</body>
</html>