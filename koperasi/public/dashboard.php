<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}
$user = $_SESSION['user'];
?>
<!doctype html>
<html>

<head>
    <title>Dashboard - Koperasi POS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body>
    <nav class="navbar navbar-expand bg-dark navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Koperasi POS</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="customers.php">Customer</a></li>
                    <li class="nav-item"><a class="nav-link" href="items.php">Item</a></li>
                    <li class="nav-item"><a class="nav-link" href="sales.php">Sales</a></li>
                    <li class="nav-item"><a class="nav-link" href="petugas.php">Petugas</a></li>
                </ul>
                <span class="navbar-text text-white">Hi, <?= htmlspecialchars($user['nama_user']) ?> | <a href="logout.php" class="text-white">Logout</a></span>
            </div>
        </div>
    </nav>
    <div class="container py-4">
        <h3>Dashboard</h3>
        <p>Selamat datang, <?= htmlspecialchars($user['nama_user']) ?> (<?= htmlspecialchars($user['level_name']) ?>)</p>


        <div class="row">
            <div class="col-md-4">
                <div class="card p-3">Jumlah Pelanggan: <?php
                                                        require_once __DIR__ . '/../lib/Database.php';
                                                        $cfg = require __DIR__ . '/../config/config.php';
                                                        $db = new Database($cfg);
                                                        $r = $db->query('SELECT COUNT(*) as c FROM customer');
                                                        echo $r->fetch_assoc()['c'];
                                                        ?></div>
            </div>
        </div>
    </div>
</body>

</html>