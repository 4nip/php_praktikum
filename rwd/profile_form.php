<?php
if(!isset($_SESSION['MEMBER'])){
    echo '<div class="alert alert-danger" role="alert">Anda harus login terlebih dahulu untuk mengakses halaman ini.</div>';
    return;
}

$id = $_GET['id'] ?? null;
$obj = new Profile();
$row = [];
if($id){
    $row = $obj->getProfile($id);
}
?>
<div class="container mt-4">
    <h3>Form Profile</h3>
    <form method="POST" action="controller/profile_controller.php" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Judul (Title)</label>
            <input type="text" class="form-control" name="title" value="<?= $row['title'] ?? '' ?>" required />
        </div>
        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="description" class="form-control" rows="4" required><?= $row['description'] ?? '' ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Subtitle</label>
            <input type="text" class="form-control" name="subtitle" value="<?= $row['subtitle'] ?? '' ?>" />
        </div>
        <div class="mb-3">
            <label class="form-label">Foto</label>
            <input type="file" name="photo" class="form-control" accept="image/*" />
            <?php if(!empty($row['photo'])) { ?>
                <div class="mt-2">
                    <img src="img/<?= $row['photo'] ?>" width="150" alt="Foto">
                </div>
                <input type="hidden" name="foto_lama" value="<?= $row['photo'] ?>">
            <?php } ?>
        </div>

        <?php if($id){ ?>
            <input type="hidden" name="idx" value="<?= $id ?>" />
            <button type="submit" name="proses" value="ubah" class="btn btn-warning">Ubah</button>
        <?php } else { ?>
            <button type="submit" name="proses" value="simpan" class="btn btn-primary">Simpan</button>
        <?php } ?>
        <a href="index.php?hal=home" class="btn btn-secondary">Batal</a>
    </form>
</div>
