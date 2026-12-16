<?php
    require __DIR__ . "/db.php";
    require __DIR__ . "/csrf.php";
    require __DIR__ . "/crud.php";

    $daftar = all_kelurahan($pdo);
    $status = $_GET["status"] ?? "";
?>
<!DOCTYPE html>
<html>
    <body>
        <?php if ($status !== ""): ?>
            <p>Status: <?= e($status) ?></p>
        <?php endif; ?>

        <p><a href="add.php">+ Tambah kelurahan</a></p>

        <table border="1" cellpadding="5" cellspacing="0">
            <tr>
                <th>ID Kelurahan</th>
                <th>Nama Kelurahan</th>
                <th>Kode Wilayah</th>
                <th>Aksi</th>
            </tr>
            <?php foreach ($daftar as $m): ?>
                <tr>
                    <td><?= (int) $m["id_kelurahan"] ?></td>
                    <td><?= e($m["nama_kelurahan"]) ?></td>
                    <td><?= e($m["kode_wilayah"]) ?></td>
                    <td>
                        <a href="edit.php?id_kelurahan=<?= (int) $m["id_kelurahan"] ?>">Edit</a>
                        <form method="post" action="delete.php" style="display:inline;">
                            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="id_kelurahan" value="<?= (int) $m["id_kelurahan"] ?>">
                            <button>Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </body>
</html>