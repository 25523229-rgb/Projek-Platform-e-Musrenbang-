<?php
require __DIR__ . "/db.php";
require __DIR__ . "/csrf.php";
require __DIR__ . "/crud_usulan.php";
require __DIR__ . "/layout.php";

$daftar = ranking_usulan($pdo);
$terbanyak = max([1, ...array_column($daftar, 'dukungan')]);
$pesan = [
    "terkirim" => "Usulan terkirim.",
    "didukung" => "Dukungan kamu tercatat.",
    "sudah" => "NIK ini sudah mendukung usulan tersebut.",
    "nik" => "NIK tidak terdaftar atau belum terverifikasi.",
    "otp" => "Kode OTP kedaluwarsa atau salah 3 kali. Ulangi lagi.",
    "gagal" => "Usulan itu tidak bisa didukung.",
][$_GET["status"] ?? ""] ?? "";

halaman_atas("Usulan dengan dukungan terbanyak");
?>
<?php if ($pesan): ?><p class="pesan"><?= e($pesan) ?></p><?php endif; ?>
<form method="post" action="vote.php">
<input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<label for="nik">Isi NIK kamu, lalu klik Dukung pada usulan pilihanmu</label>
<input id="nik" name="nik" inputmode="numeric" maxlength="16" required>
<div class="gulung"><table>
<tr><th>Peringkat</th><th>Usulan</th><th>Pengusul</th><th>Status</th><th>Dukungan</th><th>Aksi</th></tr>
<?php foreach ($daftar as $i => $u): ?>
<tr>
<td><?= $i + 1 ?></td>
<td><?= e($u["deskripsi_usulan"]) ?><br><small><?= e($u["lokasi_detail"]) ?>, <?= e($u["nama_kelurahan"]) ?> (<?= e($u["nama_kategori"]) ?>)</small></td>
<td><?= e($u["nama_lengkap"]) ?></td>
<td><?= e($u["status_verifikasi"]) ?></td>
<td><?= (int) $u["dukungan"] ?> suara<meter max="<?= $terbanyak ?>" value="<?= (int) $u["dukungan"] ?>"></meter></td>
<td><?php if ($u["status_verifikasi"] !== "ditolak"): ?><button name="id_usulan" value="<?= (int) $u["id_usulan"] ?>">Dukung</button><?php endif; ?></td>
</tr>
<?php endforeach; ?>
</table></div>
</form>
</main></body></html>
