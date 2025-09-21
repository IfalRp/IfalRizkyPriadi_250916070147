<?php
session_start();
if (!isset($_SESSION['user'])) header('Location: index.php');
require_once __DIR__ . '/../lib/Database.php';
$config = require __DIR__ . '/../config/config.php';
$db = new Database($config);
if (isset($_POST['save'])) {
    $id = intval($_POST['id'] ?? 0);
    $nama = $db->escape($_POST['nama_item']);
    $uom = $db->escape($_POST['uom']);
    $hb = floatval($_POST['harga_beli']);
    $hj = floatval($_POST['harga_jual']);
    if ($id > 0) {
        $db->query("UPDATE item SET nama_item='$nama', uom='$uom', harga_beli=$hb, harga_jual=$hj WHERE id_item=$id");
    } else {
        $db->query("INSERT INTO item (nama_item,uom,harga_beli,harga_jual) VALUES ('$nama','$uom',$hb,$hj)");
    }
    header('Location: items.php');
    exit;
}
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $db->query("DELETE FROM item WHERE id_item=$id");
    header('Location: items.php');
}
$items = $db->query('SELECT * FROM item ORDER BY id_item DESC');
?>
<!doctype html>
<html>

<head>
    <title>Item</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body>
    <?php include 'partials/nav.php'; ?>
    <div class="container py-4">
        <h3>Item</h3>
        <div class="row">
            <div class="col-md-5">
                <form method="post">
                    <input type="hidden" name="id" id="id">
                    <div class="mb-2"><label>Nama Item</label><input name="nama_item" id="nama_item" class="form-control" required></div>
                    <div class="mb-2"><label>UOM</label><input name="uom" id="uom" class="form-control"></div>
                    <div class="mb-2"><label>Harga Beli</label><input name="harga_beli" id="harga_beli" class="form-control"></div>
                    <div class="mb-2"><label>Harga Jual</label><input name="harga_jual" id="harga_jual" class="form-control"></div>
                    <button name="save" class="btn btn-success">Simpan</button>
                </form>
            </div>
            <div class="col-md-7">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>UOM</th>
                            <th>Harga Jual</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($r = $items->fetch_assoc()): ?>
                            <tr>
                                <td><?= $r['id_item'] ?></td>
                                <td><?= htmlspecialchars($r['nama_item']) ?></td>
                                <td><?= htmlspecialchars($r['uom']) ?></td>
                                <td><?= number_format($r['harga_jual'], 2) ?></td>
                                <td>
                                    <a href="#" onclick="edit(<?= htmlspecialchars(json_encode($r)) ?>)" class="btn btn-sm btn-primary">Edit</a>
                                    <a href="?delete=<?= $r['id_item'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script>
        function edit(d) {
            document.getElementById('id').value = d.id_item;
            document.getElementById('nama_item').value = d.nama_item;
            document.getElementById('uom').value = d.uom;
            document.getElementById('harga_beli').value = d.harga_beli;
            document.getElementById('harga_jual').value = d.harga_jual;
        }
    </script>
</body>

</html>