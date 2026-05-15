<?php
$id = $_GET['id'] ?? null;
if(!$id){
    header('Location:index.php?hal=level_list');
}
$obj = new Level();
$row = $obj->getLevel($id);
?>
<div class="card" style="width: 18rem;">
  <div class="card-body">
    <h5 class="card-title"><?= $row['nama'] ?></h5>
    <h6 class="card-subtitle mb-2 text-body-secondary">Level ID: <?= $row['id'] ?></h6>
    <a href="index.php?hal=level_list" class="card-link">Kembali</a>
  </div>
</div>