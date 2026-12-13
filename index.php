<?php
require_once 'data.php';
require_once 'classes/Pesanan.php';

function rupiah($angka) { return 'Rp ' . number_format($angka, 0, ',', '.'); }
function aman($teks)    { return htmlspecialchars($teks); }

$errors = [];
$pesanan = null;
$nama = '';
$jenis = '';
$jumlah = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim((string) ($_POST['nama'] ?? ''));
    $jenis = (string) ($_POST['jenis'] ?? '');
    $jumlah = (array) ($_POST['jumlah'] ?? []);

    if ($nama === '') {
        $errors[] = 'Nama pelanggan belum diisi.';
    }
    if (!in_array($jenis, ['dinein', 'takeaway', 'delivery'])) {
        $errors[] = 'Pilih jenis pesanan.';
    }

    $pesanan = new Pesanan($nama, $jenis);
    foreach ($daftarMenu as $i => $menu) {
        $qty = (int) ($jumlah[$i] ?? 0);
        if ($qty < 0 || $qty > 20) {
            $errors[] = 'Jumlah ' . $menu->getNama() . ' harus 0 sampai 20.';
        } elseif ($qty > 0) {
            $pesanan->tambahItem($menu, $qty);
        }
    }
    if (count($pesanan->getItems()) === 0) {
        $errors[] = 'Pilih minimal satu menu.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Pemesanan Makanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4" style="max-width: 720px">
    <h1 class="h3 text-success">Sistem Pemesanan Makanan</h1>
    <p class="mb-1">Dibuat oleh: Fathimah Azzahra (701250012)</p>
    <p class="text-muted">Diskon 5% mulai Rp 50.000 dan 10% mulai Rp 100.000.</p>

    <?php foreach ($errors as $error): ?>
        <div class="alert alert-danger"><?= aman($error) ?></div>
    <?php endforeach; ?>

    <form method="post" class="card card-body mb-4">
        <label class="form-label">Nama pelanggan</label>
        <input class="form-control mb-3" name="nama" value="<?= aman($nama) ?>">

        <label class="form-label">Jenis pesanan</label>
        <select class="form-select mb-3" name="jenis">
            <option value="">-- Pilih --</option>
            <?php foreach (['dinein' => 'Makan di tempat', 'takeaway' => 'Bawa pulang (+Rp 2.000)', 'delivery' => 'Diantar (+Rp 10.000)'] as $nilai => $label): ?>
                <option value="<?= $nilai ?>" <?= $jenis === $nilai ? 'selected' : '' ?>><?= $label ?></option>
            <?php endforeach; ?>
        </select>

        <table class="table align-middle">
            <tr><th>Menu</th><th>Kategori</th><th>Harga</th><th>Jumlah</th></tr>
            <?php foreach ($daftarMenu as $i => $menu): ?>
                <tr>
                    <td><?= aman($menu->getNama()) ?></td>
                    <td><?= aman($menu->getKategori()) ?></td>
                    <td><?= rupiah($menu->getHarga()) ?></td>
                    <td><input type="number" class="form-control" name="jumlah[<?= $i ?>]" min="0" max="20"
                               value="<?= (int) ($jumlah[$i] ?? 0) ?>"></td>
                </tr>
            <?php endforeach; ?>
        </table>
        <button class="btn btn-success">Pesan sekarang</button>
    </form>

    <?php if ($pesanan !== null && empty($errors)): ?>
        <div class="card card-body">
            <h2 class="h5">Struk pesanan</h2>
            <p><?= aman($pesanan->getPelanggan()) ?>, <?= $pesanan->getNamaJenis() ?></p>
            <table class="table">
                <?php foreach ($pesanan->getItems() as $item): ?>
                    <tr>
                        <td><?= aman($item['menu']->getNama()) ?> x <?= $item['jumlah'] ?></td>
                        <td class="text-end"><?= rupiah($item['menu']->getHarga() * $item['jumlah']) ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr><td>Subtotal</td><td class="text-end"><?= rupiah($pesanan->hitungSubtotal()) ?></td></tr>
                <tr><td>Diskon</td><td class="text-end">- <?= rupiah($pesanan->hitungDiskon()) ?></td></tr>
                <tr><td>Biaya tambahan</td><td class="text-end"><?= rupiah($pesanan->hitungBiaya()) ?></td></tr>
                <tr class="fw-bold"><td>Total bayar</td><td class="text-end"><?= rupiah($pesanan->hitungTotal()) ?></td></tr>
            </table>
        </div>
    <?php endif; ?>
</div>
</body>
</html>