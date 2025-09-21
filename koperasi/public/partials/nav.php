<?php if (!isset($_SESSION)) session_start(); ?>
<nav class="navbar navbar-expand bg-dark navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">Koperasi POS</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="customers.php">Customer</a></li>
                <li class="nav-item"><a class="nav-link" href="items.php">Item</a></li>
                <li class="nav-item"><a class="nav-link" href="sales.php">Sales</a></li>
                <li class="nav-item"><a class="nav-link" href="petugas.php">Petugas</a></li>
                <li class="nav-item"><a class="nav-link" href="report.php">Laporan</a></li>
            </ul>
            <span class="navbar-text text-white">Hi, <?= htmlspecialchars($_SESSION['user']['nama_user'] ?? 'Guest') ?> | <a href="logout.php" class="text-white">Logout</a></span>
        </div>
    </div>
</nav>