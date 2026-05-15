<?php
if(!isset($_SESSION['MEMBER'])){
    echo '<div class="alert alert-danger" role="alert">Anda harus login terlebih dahulu untuk mengakses halaman ini.</div>';
    return;
}

$obj = new Skill(); 
$rs = $obj->index();
?>

<div class="container mt-4">
    <h3>Data Skills</h3>
    <a href="index.php?hal=skill_form" class="btn btn-primary mb-3">
        <i class="bi bi-plus-circle"></i> Tambah Skill
    </a>
    
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Nama Skill</th>
                <th>Icon Class</th>
                <th width="20%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($rs)) {
                $no = 1;
                foreach ($rs as $row) { ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><strong><i class="bi <?= htmlspecialchars($row['icon']) ?> me-2"></i><?= htmlspecialchars($row['nama']) ?></strong></td>
                        <td><?= htmlspecialchars($row['icon']) ?></td>
                        <td>
                            <a href="index.php?hal=skill_form&id=<?= $row['id'] ?>"
                                class="btn btn-warning btn-sm" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form method="POST" action="controller/skill_controller.php"
                                style="display:inline;">
                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                <button type="submit" name="proses" value="hapus"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Hapus data skill ini?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php }
            } else { ?>
                <tr>
                    <td colspan="4" class="text-center">
                        Belum ada data skill yang ditambahkan.
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
