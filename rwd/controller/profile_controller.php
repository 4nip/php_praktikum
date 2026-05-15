<?php
include_once '../koneksi.php';
include_once '../models/Profile.php';

$tombol = isset($_REQUEST['proses']) ? $_REQUEST['proses'] : '';

$obj = new Profile();

switch ($tombol) {
    case 'simpan':
        $foto = '';
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
            $foto = time() . '_' . $_FILES['photo']['name'];
            move_uploaded_file($_FILES['photo']['tmp_name'], '../img/' . $foto);
        }

        $data = [
            $_POST['title'],
            $_POST['description'],
            $_POST['subtitle'],
            $foto
        ];
        $obj->simpan($data);
        break;

    case 'ubah':
        $foto = $_POST['foto_lama'] ?? '';
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
            $foto = time() . '_' . $_FILES['photo']['name'];
            move_uploaded_file($_FILES['photo']['tmp_name'], '../img/' . $foto);
        }

        $data = [
            $_POST['title'],
            $_POST['description'],
            $_POST['subtitle'],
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

header('Location: ../index.php?hal=home');
exit;
