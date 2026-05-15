<?php
if(!isset($_SESSION['MEMBER'])){
    echo '<div class="alert alert-danger" role="alert">Anda harus login terlebih dahulu untuk mengakses halaman ini.</div>';
    return;
}

$id = $_GET['id'] ?? null;
$obj = new Studies();
$row = [];
if($id){
    $row = $obj->getStudies($id);
}

$objLevel = new Level();
$rsLevel = $objLevel->index();
?>
<div class="container mt-4">
    <h3>Form Studies</h3>
    <form method="POST" action="controller/studies_controller.php" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Nama Institusi</label>
            <input type="text" class="form-control" name="nama" value="<?= $row['nama'] ?? '' ?>" required />
        </div>
        <div class="mb-3">
            <label class="form-label">Tingkat / Level</label>
            <select name="idlevel" class="form-select" required>
                <option value="">-- Pilih Level --</option>
                <?php foreach($rsLevel as $level){ 
                    $sel = ($level['id'] == ($row['idlevel'] ?? '')) ? 'selected' : '';
                ?>
                    <option value="<?= $level['id'] ?>" <?= $sel ?>><?= $level['nama'] ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Keterangan</label>
            <textarea name="keterangan" class="form-control"><?= $row['keterangan'] ?? '' ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Tahun Lulus</label>
            <input type="number" name="tahun_lulus" class="form-control" value="<?= $row['tahun_lulus'] ?? '' ?>" />
        </div>
        <div class="mb-3">
            <label class="form-label">Foto Sekolah</label>
            <input type="file" name="foto_sekolah" class="form-control" accept="image/*" />
            <?php if(!empty($row['foto_sekolah'])) { ?>
                <div class="mt-2">
                    <img src="img/<?= $row['foto_sekolah'] ?>" width="150" alt="Foto Sekolah">
                </div>
                <input type="hidden" name="foto_lama" value="<?= $row['foto_sekolah'] ?>">
            <?php } ?>
        </div>

        <?php if($id){ ?>
            <input type="hidden" name="idx" value="<?= $id ?>" />
            <button type="submit" name="proses" value="ubah" class="btn btn-warning">Ubah</button>
        <?php } else { ?>
            <button type="submit" name="proses" value="simpan" class="btn btn-primary">Simpan</button>
        <?php } ?>
        <a href="index.php?hal=studies_list" class="btn btn-secondary">Batal</a>
    </form>
</div>
