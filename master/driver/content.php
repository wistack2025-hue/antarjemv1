<?php
include'config.php';
error_reporting(0);
$page = $_GET['page'] ?? 'dashboard';
$base_path = 'modul/';
$modules = [
'prosessatu',
'prosesdua',
'prosestiga',
'orders',
'ordersdua',
'orderstiga',
'bantuan',
'riwayat',
'verifikasi',
'verifikasiproses',
'verifikasiberhasil',
'profil',
'updateprofil',
'rekening',
'bantuan',
'referral',
'penarikan',
'penghasilan'




];

$operations = [
'add', 'insert', 'edit', 'update', 'del', 'detail', 'detaildel','monitoring'

];

$page_parts = explode('-', $page);
$module = $page_parts[0];
$operation = isset($page_parts[1]) ? $page_parts[1] : '';

if (!in_array($module, $modules)) {
$module = 'dashboard';
$operation = '';
}

$file_name = $operation ? "$module-$operation" : $module;
$file_path = "$base_path$module/$file_name.php";


if ($module === 'dashboard') {
$file_path = "{$base_path}home/home.php";
}


if (file_exists($file_path)) {
include $file_path;
} else {
include "{$base_path}home/home.php";
}
?>