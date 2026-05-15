<?php
if(!isset($_SESSION['MEMBER'])){
    echo '<div class="alert alert-danger" role="alert">Anda harus login terlebih dahulu untuk mengakses halaman ini.</div>';
    return;
}

$id = $_GET['id'] ?? null;
$obj = new Skill();
$row = [];
if($id){
    $row = $obj->getSkill($id);
}
?>
<div class="container mt-4">
    <h3>Form Skill</h3>
    <form method="POST" action="controller/skill_controller.php">
        <div class="mb-3">
            <label class="form-label">Nama Skill</label>
            <input type="text" class="form-control" name="nama" value="<?= $row['nama'] ?? '' ?>" required />
        </div>
        <div class="mb-3">
            <label class="form-label">Icon Class (e.g. bi-code-slash)</label>
            <input type="text" class="form-control" name="icon" value="<?= $row['icon'] ?? 'bi-check-circle' ?>" />
            <small class="text-muted">Cari icon di <a href="https://icons.getbootstrap.com/" target="_blank">Bootstrap Icons</a></small>
        </div>
        <?php if($id){ ?>
            <input type="hidden" name="idx" value="<?= $id ?>" />
            <button type="submit" name="proses" value="ubah" class="btn btn-warning">Ubah</button>
        <?php } else { ?>
            <button type="submit" name="proses" value="simpan" class="btn btn-primary">Simpan</button>
        <?php } ?>
        <a href="index.php?hal=skill_list" class="btn btn-secondary">Batal</a>
    </form>
</div>
