<?php
$objProfile = new Profile();
$rsProfile = $objProfile->index();
?>


<?php if (!empty($rsProfile)) { 
  foreach ($rsProfile as $profile) { ?>
    <div class="card mb-4" style="max-width: 100%;">
      <div class="row g-0">
        <div class="col-md-4 d-flex align-items-center justify-content-center p-3">
          <?php if(!empty($profile['photo'])) { ?>
            <img src="img/<?= $profile['photo'] ?>" class="img-fluid rounded" alt="Profile Picture" style="max-height: 300px; width: auto; object-fit: contain;">
          <?php } else { ?>
            <img src="img/nophoto.jpg" class="img-fluid rounded" alt="No Picture" style="max-height: 300px; width: auto; object-fit: contain;">
          <?php } ?>
        </div>
        <div class="col-md-8 position-relative">
          <div class="card-body h-100 d-flex flex-column justify-content-center">
            <h3 class="card-title fw-bold mb-1"><?= htmlspecialchars($profile['title']) ?></h3>
            <p class="text-muted mb-3"><i class="bi bi-person-badge me-2"></i><?= htmlspecialchars($profile['subtitle']) ?></p>
            <p class="card-text fs-5" style="line-height: 1.6; text-align: justify;">
              <?= nl2br(htmlspecialchars($profile['description'])) ?>
            </p>
            
            <?php if(isset($_SESSION['MEMBER'])){ ?>
              <div class="position-absolute top-0 end-0 p-3">
                <a href="index.php?hal=profile_form&id=<?= $profile['id'] ?>" class="btn btn-warning btn-sm" title="Edit Profile">
                  <i class="bi bi-pencil"></i>
                </a>
              </div>
            <?php } ?>
          </div>
        </div>
      </div>
    </div>
<?php } 
} else { ?>
    <div class="alert alert-info" role="alert">
      Belum ada data profil yang ditambahkan.
    </div>
<?php } ?>