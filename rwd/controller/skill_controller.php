<?php
include_once '../koneksi.php';
include_once '../models/Skill.php';

$tombol = isset($_REQUEST['proses']) ? $_REQUEST['proses'] : '';

$obj = new Skill();

switch ($tombol) {
    case 'simpan':
        $data = [
            $_POST['nama'],
            $_POST['icon'] ?: 'bi-check-circle'
        ];
        $obj->simpan($data);
        break;

    case 'ubah':
        $data = [
            $_POST['nama'],
            $_POST['icon'] ?: 'bi-check-circle',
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

header('Location: ../index.php?hal=skill_list');
exit;
