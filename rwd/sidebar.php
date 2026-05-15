<?php
$objSkill = new Skill();
$rsSkill = $objSkill->index();
?>
<ul class="list-group">
  <li class="list-group-item active d-flex justify-content-between align-items-center" aria-current="true">
    Keahlian Utama
    <?php if(isset($_SESSION['MEMBER'])){ ?>
      <a href="index.php?hal=skill_list" class="btn btn-sm btn-light p-1" title="Kelola Skills" style="line-height: 1;">
        <i class="bi bi-gear text-primary"></i>
      </a>
    <?php } ?>
  </li>
  
  <?php if (!empty($rsSkill)) { 
    foreach ($rsSkill as $skill) { ?>
      <li class="list-group-item">
        <i class="bi <?= htmlspecialchars($skill['icon']) ?> me-2"></i>
        <?= htmlspecialchars($skill['nama']) ?>
      </li>
  <?php } 
  } else { ?>
      <li class="list-group-item text-muted">Belum ada skill</li>
  <?php } ?>
</ul>