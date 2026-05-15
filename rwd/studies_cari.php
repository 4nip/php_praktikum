<?php
$obj = new Studies();
$keyword = $_GET['keyword'] ?? '';
$rs = $obj->cari($keyword);
?>
<div class="container mt-4">
    <h3>Hasil Pencarian Studies: <?= htmlspecialchars($keyword) ?></h3>
    <?php if(isset($_SESSION['MEMBER'])){ ?>
    <a href="index.php?hal=studies_form" class="btn btn-primary mb-3">
        <i class="bi bi-plus-circle"></i> Tambah Studies
    </a>
    <?php } ?>
    
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Foto</th>
                <th>Nama</th>
                <th>Tingkat</th>
                <th>Tahun Lulus</th>
                <th width="15%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($rs)) {
                $no = 1;
                foreach ($rs as $row) { ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <?php if(!empty($row['foto_sekolah'])) { ?>
                                <img src="img/<?= $row['foto_sekolah'] ?>" width="60" class="img-thumbnail" alt="Sekolah">
                            <?php } else { ?>
                                <img src="img/nophoto.jpg" width="60" class="img-thumbnail" alt="No Photo">
                            <?php } ?>
                        </td>
                        <td><strong><?= htmlspecialchars($row['nama']) ?></strong></td>
                        <td><?= htmlspecialchars($row['tingkat']) ?></td>
                        <td><?= htmlspecialchars($row['tahun_lulus']) ?></td>
                        <td>
                            <a href="index.php?hal=studies_detail&id=<?= $row['id'] ?>"
                                class="btn btn-info btn-sm" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>

                            <?php if(isset($_SESSION['MEMBER'])){ ?>
                            <a href="index.php?hal=studies_form&id=<?= $row['id'] ?>"
                                class="btn btn-warning btn-sm" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form method="POST" action="controller/studies_controller.php"
                                style="display:inline;">
                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                <button type="submit" name="proses" value="hapus"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Hapus data ini?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            <?php } ?>
                        </td>
                    </tr>
                <?php }
            } else { ?>
                <tr>
                    <td colspan="6" class="text-center">
                        Data tidak ditemukan.
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>