<?php
if(!isset($_SESSION['MEMBER'])){
    echo '<div class="alert alert-danger" role="alert">Anda harus login terlebih dahulu untuk mengakses halaman ini.</div>';
    return;
}

$id = $_GET['id'] ?? null;
$obj = new Level();
$row = [];
if($id){
    $row = $obj->getLevel($id);
}
?>
<div class="container mt-4">
    <h3>Form Level</h3>
    <form method="POST" action="controller/level_controller.php">
        <div class="mb-3">
            <label class="form-label">Nama Level</label>
            <input type="text" class="form-control" name="nama" value="<?= $row['nama'] ?? '' ?>" required />
        </div>
        <?php if($id){ ?>
            <input type="hidden" name="idx" value="<?= $id ?>" />
            <button type="submit" name="proses" value="ubah" class="btn btn-warning">Ubah</button>
        <?php } else { ?>
            <button type="submit" name="proses" value="simpan" class="btn btn-primary">Simpan</button>
        <?php } ?>
        <a href="index.php?hal=level_list" class="btn btn-secondary">Batal</a>
    </form>
</div>