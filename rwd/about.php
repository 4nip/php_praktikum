<?php
$objAbout = new About();
$rsAbout = $objAbout->index();
?>

<div class="accordion" id="accordionAboutMe">
  <?php if (!empty($rsAbout)) {
    $index = 0;
    foreach ($rsAbout as $row) { 
      $collapseId = "collapseAbout_" . $row['id'];
      $isShow = ($index == 0) ? "show" : "";
      $isCollapsed = ($index == 0) ? "" : "collapsed";
      $ariaExpanded = ($index == 0) ? "true" : "false";
  ?>
  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button <?= $isCollapsed ?>" type="button" data-bs-toggle="collapse" data-bs-target="#<?= $collapseId ?>" aria-expanded="<?= $ariaExpanded ?>" aria-controls="<?= $collapseId ?>">
        <?= htmlspecialchars($row['title']) ?>
      </button>
    </h2>
    <div id="<?= $collapseId ?>" class="accordion-collapse collapse <?= $isShow ?>" data-bs-parent="#accordionAboutMe">
      <div class="accordion-body">
        <?= nl2br($row['description']) ?>
      </div>
    </div>
  </div>
  <?php 
      $index++;
    } 
  } else { ?>
    <div class="alert alert-info" role="alert">
      Belum ada data About Me.
    </div>
  <?php } ?>
</div>