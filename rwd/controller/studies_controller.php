<?php
session_start();
include_once '../koneksi.php';
include_once '../models/Studies.php';

$tombol = isset($_REQUEST['proses']) ? $_REQUEST['proses'] : ''; 
$obj = new Studies();

if (in_array($tombol, ['simpan', 'ubah', 'hapus'])) {
    if(!isset($_SESSION['MEMBER'])){
        header('Location: ../index.php?hal=login');
        exit;
    }
}

switch ($tombol) {
    case 'simpan':
        $foto = '';
        if (isset($_FILES['foto_sekolah']) && $_FILES['foto_sekolah']['error'] == 0) {
            $foto = time() . '_' . $_FILES['foto_sekolah']['name'];
            move_uploaded_file($_FILES['foto_sekolah']['tmp_name'], '../img/' . $foto);
        }

        $data = [
            $_POST['nama'],
            $_POST['idlevel'],
            $_POST['keterangan'],
            $_POST['tahun_lulus'],
            $foto
        ];
        $obj->simpan($data);
        break;

    case 'ubah':
        $foto = $_POST['foto_lama'] ?? '';
        if (isset($_FILES['foto_sekolah']) && $_FILES['foto_sekolah']['error'] == 0) {
            $foto = time() . '_' . $_FILES['foto_sekolah']['name'];
            move_uploaded_file($_FILES['foto_sekolah']['tmp_name'], '../img/' . $foto);
        }

        $data = [
            $_POST['nama'],
            $_POST['idlevel'],
            $_POST['keterangan'],
            $_POST['tahun_lulus'],
            $foto,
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

if (isset($_GET['proses_cari'])) {
    $obj->cari($_GET['keyword']);
    header('Location: ../index.php?hal=studies_cari');
    exit;
}

header('Location: ../index.php?hal=studies_list');
exit;