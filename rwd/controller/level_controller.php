<?php
session_start();
include_once '../koneksi.php';
include_once '../models/Level.php';

$tombol = isset($_REQUEST['proses']) ? $_REQUEST['proses'] : '';
$obj = new Level();

if (in_array($tombol, ['simpan', 'ubah', 'hapus'])) {
    if(!isset($_SESSION['MEMBER'])){
        header('Location: ../index.php?hal=login');
        exit;
    }
}

switch ($tombol) {
    case 'simpan':
        $data = [
            $_POST['nama']
        ];
        $obj->simpan($data);
        break;

    case 'ubah':
        $data = [
            $_POST['nama'],
            $_POST['idx']
        ];
        $obj->ubah($data);
        break;

    case 'hapus':
        $id = isset($_POST['id']) ? $_POST['id'] : (isset($_GET['id']) ? $_GET['id'] : null);
        if ($id) {
            $obj->hapus($id);
        }
        break;

    default:
        break;
}

header('Location: ../index.php?hal=level_list');
exit;