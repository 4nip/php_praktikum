<?php
$id = $_GET['id'] ?? null;
if(!$id){
    header('Location:index.php?hal=studies_list');
}
$obj = new Studies();
$row = $obj->getStudies($id);
?>
<div class="card" style="width: 100%;">
  <div class="row g-0">
    <div class="col-md-4">
      <img src="img/<?= $row['foto_sekolah'] ?? 'no_image.jpg' ?>" class="img-fluid rounded-start" alt="...">
    </div>
    <div class="col-md-8">
      <div class="card-body">
        <h5 class="card-title"><?= $row['nama'] ?> (<?= $row['tingkat'] ?>)</h5>
        <p class="card-text"><strong>Tahun Lulus:</strong> <?= $row['tahun_lulus'] ?></p>
        <p class="card-text"><strong>Keterangan:</strong> <?= $row['keterangan'] ?></p>
        <a href="index.php?hal=studies_list" class="btn btn-primary">Kembali</a>
      </div>
    </div>
  </div>
</div>