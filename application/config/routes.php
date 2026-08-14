<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| Routing aplikasi lelang.
*/

$route['default_controller'] = 'lelang';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Auth
$route['login'] = 'auth/login';
$route['register'] = 'auth/register';
$route['logout'] = 'auth/logout';

// Lelang (publik)
$route['lelang'] = 'lelang/index';
$route['lelang/detail/(:num)'] = 'lelang/detail/$1';
$route['lelang/bid/(:num)'] = 'lelang/bid/$1';

// Notifikasi (user login)
$route['notifikasi'] = 'notifikasi/index';
$route['notifikasi/baca/(:num)'] = 'notifikasi/baca/$1';

// Admin / penjual
$route['admin'] = 'admin/index';
$route['admin/dashboard'] = 'admin/index';
$route['admin/barang'] = 'admin/barang_list';
$route['admin/barang/tambah'] = 'admin/barang_tambah';
$route['admin/barang/edit/(:num)'] = 'admin/barang_edit/$1';
$route['admin/barang/hapus/(:num)'] = 'admin/barang_hapus/$1';

// Cron (dipanggil dari command line, lihat README)
$route['cron/tutup_lelang'] = 'cron/tutup_lelang';
$route['cron/buka_lelang'] = 'cron/buka_lelang';
