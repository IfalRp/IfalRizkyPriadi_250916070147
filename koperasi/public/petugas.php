<?php
session_start();
if (!isset($_SESSION['user'])) header('Location:index.php');
require_once __DIR__ . '/../lib/Database.php';
$config = require __DIR__ . '/../config/config.php';
$db = new Database($config);
$levels = $db->query('SELECT * FROM level');


if (isset($_POST['save'])) {
    $id = intval($_POST['id'] ?? 0);
    $nama = $db->escape($_POST['nama_user']);
    $username = $db->escape($_POST['username']);
    $level = intval($_POST['id_level']);
    $pass = $_POST['password'] ?? '';
    if ($id > 0) {
        if (!empty($pass)) {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $db->query("UPDATE petugas SET nama_user='$nama', username='$username', password='$hash', id_level=$level WHERE id_user=$id");
        } else {
            $db->query("UPDATE petugas SET nama_user='$nama', username='$username', id_level=$level WHERE id_user=$id");
        }
    } else {
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $db->query("INSERT INTO petugas (nama_user, username, password, id_level) VALUES ('$nama','$username','$hash',$level)");
    }
    header('Location: petugas.php');
    exit;
}
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $db->query("DELETE FROM petugas WHERE id_user=$id");
    header('Location: petugas.php');
}
$users = $db->query('SELECT p.*, l.level_name FROM petugas p JOIN level l ON p.id_level=l.id_level');
?>
<!doctype html>
<html>

<head>
    <title>Petugas</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body>
    <?php include 'partials/nav.php'; ?>
    <div class="container py-4">
        <h3>Petugas / User</h3>
        <div class="row">
            <div class="col-md-4">
                <form method="post">
                    <input type="hidden" name="id" id="id">
                    <div class="mb-2"><label>Nama</label><input name="nama_user" id="nama_user" class="form-control" required></div>
                    <div class="mb-2"><label>Username</label><input name="username" id="username" class="form-control" required></div>
                    <div class="mb-2"><label>Password</label><input name="password" id="password" class="form-control"></div>
                    <div class="mb-2"><label>Level</label>
                        <select name="id_level" id="id_level" class="form-control">
                            <?php while ($lv = $levels->fetch_assoc()): ?>
                                <option value="<?= $lv['id_level'] ?>"><?= $lv['level_name'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <button name="save" class="btn btn-success">Simpan</button>
                </form>
            </div>
            <div class="col-md-8">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Level</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($u = $users->fetch_assoc()): ?>
                            <tr>
                                <td><?= $u['id_user'] ?></td>
                                <td><?= htmlspecialchars($u['nama_user']) ?></td>
                                <td><?= htmlspecialchars($u['username']) ?></td>
                                <td><?= htmlspecialchars($u['level_name']) ?></td>
                                <td>
                                    <a href="#" class="btn btn-sm btn-primary" onclick="edit(<?= htmlspecialchars(json_encode($u)) ?>)">Edit</a>
                                    <a href="?delete=<?= $u['id_user'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')">Hapus</a>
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
            document.getElementById('id').value = d.id_user;
            document.getElementById('nama_user').value = d.nama_user;
            document.getElementById('username').value = d.username;
            document.getElementById('id_level').value = d.id_level;
        }
    </script>
</body>

</html>