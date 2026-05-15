<?php
$obj = new Level(); 
$rs = $obj->index();
?>

<div class="container mt-4">
    <h3>Data Level</h3>
    <?php if(isset($_SESSION['MEMBER'])){ ?>
    <a href="index.php?hal=level_form" class="btn btn-primary mb-3">
        <i class="bi bi-plus-circle"></i> Tambah Level
    </a>
    <?php } ?>
    
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Nama Level</th>
                <th width="20%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($rs)) {
                $no = 1;
                foreach ($rs as $row) { ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><strong><?= htmlspecialchars($row['nama']) ?></strong></td>
                        <td>
                            <a href="index.php?hal=level_detail&id=<?= $row['id'] ?>"
                                class="btn btn-info btn-sm" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>

                            <?php if(isset($_SESSION['MEMBER'])){ ?>
                            <a href="index.php?hal=level_form&id=<?= $row['id'] ?>"
                                class="btn btn-warning btn-sm" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form method="POST" action="controller/level_controller.php"
                                style="display:inline;">
                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                <button type="submit" name="proses" value="hapus"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Hapus data level ini?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            <?php } ?>
                        </td>
                    </tr>
                <?php }
            } else { ?>
                <tr>
                    <td colspan="3" class="text-center">
                        Belum ada data level yang ditambahkan.
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>