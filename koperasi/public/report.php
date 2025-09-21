<?php
session_start();
if (!isset($_SESSION['user'])) header('Location:index.php');

require_once __DIR__ . '/../lib/Database.php';
$config = require __DIR__ . '/../config/config.php';
$db = new Database($config);

$customers = $db->query("SELECT * FROM customer ORDER BY nama_customer");

$from = $_GET['from'] ?? '';
$to   = $_GET['to'] ?? '';
$id_customer = intval($_GET['id_customer'] ?? 0);

$sql = "SELECT s.*, c.nama_customer 
        FROM sales s 
        LEFT JOIN customer c ON s.id_customer=c.id_customer 
        WHERE 1=1";

if ($from != '' && $to != '') {
    $sql .= " AND DATE(s.tgl_sales) BETWEEN '" . $db->escape($from) . "' AND '" . $db->escape($to) . "'";
}

if ($id_customer > 0) {
    $sql .= " AND s.id_customer=$id_customer";
}

$sql .= " ORDER BY s.id_sales DESC";
$sales = $db->query($sql);

// hitung grand total
$grandTotal = 0;
if ($sales && $sales->num_rows > 0) {
    // rewind cursor karena fetch_assoc di bawah akan dipakai ulang
    $allRows = [];
    while ($row = $sales->fetch_assoc()) {
        $grandTotal += (float)$row['total'];
        $allRows[] = $row;
    }
}
?>
<!doctype html>
<html>

<head>
    <title>Laporan Transaksi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body>
    <?php include 'partials/nav.php'; ?>
    <div class="container py-4">
        <h3>Laporan Transaksi</h3>

        <form method="get" class="row g-2 mb-4">
            <div class="col-md-3">
                <label>Dari Tanggal</label>
                <input type="date" name="from" value="<?= htmlspecialchars($from) ?>" class="form-control">
            </div>
            <div class="col-md-3">
                <label>Sampai Tanggal</label>
                <input type="date" name="to" value="<?= htmlspecialchars($to) ?>" class="form-control">
            </div>
            <div class="col-md-3">
                <label>Customer</label>
                <select name="id_customer" class="form-control">
                    <option value="0">-- Semua --</option>
                    <?php while ($c = $customers->fetch_assoc()): ?>
                        <option value="<?= $c['id_customer'] ?>" <?= $id_customer == $c['id_customer'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['nama_customer']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-3 align-self-end">
                <button type="submit" class="btn btn-primary">Filter</button>
                <button type="button" onclick="window.print()" class="btn btn-secondary">Cetak</button>
            </div>
        </form>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Tanggal</th>
                    <th>Customer</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($allRows)): ?>
                    <?php foreach ($allRows as $s): ?>
                        <tr>
                            <td><?= $s['id_sales'] ?></td>
                            <td><?= $s['tgl_sales'] ?></td>
                            <td><?= htmlspecialchars($s['nama_customer']) ?></td>
                            <td><?= number_format((float)$s['total'], 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr class="table-secondary fw-bold">
                        <td colspan="3" class="text-end">Grand Total</td>
                        <td><?= number_format($grandTotal, 2) ?></td>
                    </tr>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center">Tidak ada data</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>

</html>