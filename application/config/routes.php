<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Frontend routes
$route['default_controller'] = 'home';
$route['tentang'] = 'home/tentang';
$route['pengurus'] = 'home/pengurus';
$route['galeri'] = 'home/galeri';
$route['kegiatan'] = 'home/kegiatan';
$route['artikel'] = 'home/artikel';
$route['artikel/(:any)'] = 'home/detail_artikel/$1';
$route['kontak'] = 'home/kontak';

// Auth routes
$route['auth/login'] = 'auth/login';
$route['auth/logout'] = 'auth/logout';

// Admin routes
$route['admin'] = 'admin/dashboard';
$route['admin/dashboard'] = 'admin/dashboard';

$route['admin/pengurus'] = 'admin/pengurus';
$route['admin/pengurus/tambah'] = 'admin/pengurus/tambah';
$route['admin/pengurus/edit/(:num)'] = 'admin/pengurus/edit/$1';
$route['admin/pengurus/hapus/(:num)'] = 'admin/pengurus/hapus/$1';

$route['admin/galeri'] = 'admin/galeri';
$route['admin/galeri/tambah'] = 'admin/galeri/tambah';
$route['admin/galeri/hapus/(:num)'] = 'admin/galeri/hapus/$1';

$route['admin/kegiatan'] = 'admin/kegiatan';
$route['admin/kegiatan/tambah'] = 'admin/kegiatan/tambah';
$route['admin/kegiatan/edit/(:num)'] = 'admin/kegiatan/edit/$1';
$route['admin/kegiatan/hapus/(:num)'] = 'admin/kegiatan/hapus/$1';

$route['admin/artikel'] = 'admin/artikel';
$route['admin/artikel/tambah'] = 'admin/artikel/tambah';
$route['admin/artikel/edit/(:num)'] = 'admin/artikel/edit/$1';
$route['admin/artikel/hapus/(:num)'] = 'admin/artikel/hapus/$1';
$route['admin/artikel/toggle_status/(:num)'] = 'admin/artikel/toggle_status/$1';

$route['admin/pengaturan'] = 'admin/pengaturan';

$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['galeri/detail/(:num)'] = 'galeri/detail/$1';

// Frontend Routes
$route['galeri'] = 'galeri/index';
$route['galeri/detail/(:num)'] = 'galeri/detail/$1';

// Admin Routes  
$route['admin/galeri'] = 'admin/galeri/index';
$route['admin/galeri/tambah'] = 'admin/galeri/tambah';
$route['admin/galeri/detail/(:num)'] = 'admin/galeri/detail/$1';
$route['admin/galeri/hapus/(:num)'] = 'admin/galeri/hapus/$1';
$route['admin/galeri/hapus_foto/(:num)'] = 'admin/galeri/hapus_foto/$1';
$route['admin/galeri/set_thumbnail/(:num)/(:num)'] = 'admin/galeri/set_thumbnail/$1/$2';

// Pengaturan Routes
$route['admin/pengaturan'] = 'admin/pengaturan/index';
$route['admin/pengaturan/index'] = 'admin/pengaturan/index';
$route['admin/pengaturan/profile'] = 'admin/pengaturan/profile';
$route['admin/pengaturan/users'] = 'admin/pengaturan/users';
$route['admin/pengaturan/backup'] = 'admin/pengaturan/backup';

$route['404_override'] = '';