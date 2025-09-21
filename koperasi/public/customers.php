<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}
require_once __DIR__ . '/../lib/Database.php';
$config = require __DIR__ . '/../config/config.php';
$db = new Database($config);


// handle create/update/delete
if (isset($_POST['save'])) {
    $id = intval($_POST['id'] ?? 0);
    $nama = $db->escape($_POST['nama_customer']);
    $alamat = $db->escape($_POST['alamat']);
    $telp = $db->escape($_POST['telp']);
    $email = $db->escape($_POST['email']);
    if ($id > 0) {
        $db->query("UPDATE customer SET nama_customer='$nama', alamat='$alamat', telp='$telp', email='$email' WHERE id_customer=$id");
    } else {
        $db->query("INSERT INTO customer (nama_customer, alamat, telp, email) VALUES ('$nama','$alamat','$telp','$email')");
    }
    header('Location: customers.php');
    exit;
}
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $db->query("DELETE FROM customer WHERE id_customer=$id");
    header('Location: customers.php');
    exit;
}
$customers = $db->query('SELECT * FROM customer ORDER BY id_customer DESC');
?>
<!doctype html>
<html>

<head>
    <title>Customer - Koperasi POS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body>
    <?php include 'partials/nav.php'; ?>
    <div class="container py-4">
        <h3>Customer</h3>
        <div class="row">
            <div class="col-md-5">
                <form method="post">
                    <input type="hidden" name="id" id="id">
                    <div class="mb-2"><label>Nama</label><input name="nama_customer" id="nama_customer" class="form-control" required></div>
                    <div class="mb-2"><label>Alamat</label><textarea name="alamat" id="alamat" class="form-control"></textarea></div>
                    <div class="mb-2"><label>Telp</label><input name="telp" id="telp" class="form-control"></div>
                    <div class="mb-2"><label>Email</label><input name="email" id="email" class="form-control"></div>
                    <button name="save" class="btn btn-success">Simpan</button>
                </form>
            </div>
            <div class="col-md-7">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>Telp</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $customers->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['id_customer'] ?></td>
                                <td><?= htmlspecialchars($row['nama_customer']) ?></td>
                                <td><?= htmlspecialchars($row['telp']) ?></td>
                                <td>
                                    <a href="#" class="btn btn-sm btn-primary" onclick="edit(<?= htmlspecialchars(json_encode($row)) ?>)">Edit</a>
                                    <a href="?delete=<?= $row['id_customer'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script>
        function edit(data) {
            document.getElementById('id').value = data.id_customer;
            document.getElementById('nama_customer').value = data.nama_customer;
            document.getElementById('alamat').value = data.alamat;
            document.getElementById('telp').value = data.telp;
            document.getElementById('email').value = data.email;
        }
    </script>
</body>

</html>