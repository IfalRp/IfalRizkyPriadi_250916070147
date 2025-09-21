<?php
session_start();
if (!isset($_SESSION['user'])) header('Location:index.php');

require_once __DIR__ . '/../lib/Database.php';
$config = require __DIR__ . '/../config/config.php';
$db = new Database($config);

$items = $db->query('SELECT * FROM item');
$customers = $db->query('SELECT * FROM customer');

// handle add to temp via POST
if (isset($_POST['add_temp'])) {
    $session_id = session_id();
    $id_item = intval($_POST['id_item']);
    $qty = intval($_POST['quantity']);
    $price = floatval($_POST['price']);
    $db->query("INSERT INTO transaction_temp (session_id, id_item, quantity, price) 
                VALUES ('$session_id',$id_item,$qty,$price)");
    header('Location: sales.php');
    exit;
}

// handle finalize
if (isset($_POST['finalize'])) {
    $id_customer = intval($_POST['id_customer']);
    $session_id = session_id();

    // buat sales header
    $db->query("INSERT INTO sales (id_customer, do_number, status, id_user, total) 
                VALUES ($id_customer, CONCAT('DO', UNIX_TIMESTAMP()), 'final', " . intval($_SESSION['user']['id_user']) . ", 0)");
    $id_sales = $db->conn()->insert_id;

    // ambil data keranjang sementara
    $temps = $db->query("SELECT t.*, i.harga_jual 
                         FROM transaction_temp t 
                         JOIN item i ON t.id_item=i.id_item 
                         WHERE session_id='$session_id'");

    $total = 0;
    if ($temps) {
        while ($t = $temps->fetch_assoc()) {
            $price  = $t['price'] > 0 ? $t['price'] : $t['harga_jual'];
            $qty    = intval($t['quantity']);
            $amount = $price * $qty;

            // simpan detail transaksi
            $db->query("INSERT INTO transaction_detail (id_sales,id_item,quantity,price,amount) 
                        VALUES ($id_sales,{$t['id_item']},$qty,$price,$amount)");

            $total += $amount;
        }
    }

    // update total transaksi
    $db->query("UPDATE sales SET total=$total WHERE id_sales=$id_sales");

    // kosongkan keranjang
    $db->query("DELETE FROM transaction_temp WHERE session_id='$session_id'");

    header('Location: sales.php');
    exit;
}

// handle delete temp
if (isset($_GET['deltemp'])) {
    $id = intval($_GET['deltemp']);
    $db->query("DELETE FROM transaction_temp WHERE id_temp=$id");
    header('Location: sales.php');
    exit;
}

// ambil keranjang sementara
$session_id = session_id();
$temp = $db->query("SELECT tt.*, i.nama_item 
                    FROM transaction_temp tt 
                    JOIN item i ON tt.id_item=i.id_item 
                    WHERE session_id='" . $db->escape($session_id) . "'");

// ambil history sales
$sales = $db->query("SELECT s.*, c.nama_customer 
                     FROM sales s 
                     LEFT JOIN customer c ON s.id_customer=c.id_customer 
                     ORDER BY id_sales DESC");
?>
<!doctype html>
<html>

<head>
    <title>Sales</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body>
    <?php include 'partials/nav.php'; ?>
    <div class="container py-4">
        <h3>Transaksi Penjualan</h3>
        <div class="row">
            <div class="col-md-5">
                <!-- Form tambah item -->
                <form method="post">
                    <div class="mb-2">
                        <label>Item</label>
                        <select name="id_item" class="form-control">
                            <?php while ($it = $items->fetch_assoc()): ?>
                                <option value="<?= $it['id_item'] ?>" data-price="<?= $it['harga_jual'] ?>">
                                    <?= $it['nama_item'] ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-2"><label>Quantity</label><input name="quantity" class="form-control" value="1"></div>
                    <div class="mb-2"><label>Price (override)</label><input name="price" class="form-control"></div>
                    <button name="add_temp" class="btn btn-secondary">Tambah</button>
                </form>

                <hr>
                <!-- Form finalize -->
                <form method="post">
                    <div class="mb-2">
                        <label>Pelanggan</label>
                        <select name="id_customer" class="form-control">
                            <?php while ($c = $customers->fetch_assoc()): ?>
                                <option value="<?= $c['id_customer'] ?>"><?= $c['nama_customer'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <button name="finalize" class="btn btn-primary">Finalisasi (Simpan)</button>
                </form>
            </div>

            <div class="col-md-7">
                <h5>Keranjang Sementara</h5>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Qty</th>
                            <th>Price</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($temp && $temp->num_rows > 0): ?>
                            <?php while ($t = $temp->fetch_assoc()): ?>
                                <tr>
                                    <td><?= htmlspecialchars($t['nama_item']) ?></td>
                                    <td><?= $t['quantity'] ?></td>
                                    <td><?= number_format($t['price'], 2) ?></td>
                                    <td><a href="?deltemp=<?= $t['id_temp'] ?>" class="btn btn-sm btn-danger">Hapus</a></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center">Keranjang kosong</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>

                <hr>
                <h5>History Sales</h5>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Tgl</th>
                            <th>Customer</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($sales && $sales->num_rows > 0): ?>
                            <?php while ($s = $sales->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $s['id_sales'] ?></td>
                                    <td><?= $s['tgl_sales'] ?></td>
                                    <td><?= htmlspecialchars($s['nama_customer']) ?></td>
                                    <td><?= number_format((float)$s['total'], 2) ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center">Belum ada transaksi</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>