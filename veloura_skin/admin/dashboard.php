<?php
session_start();
require_once "../config.php";

// Memastikan admin sudah login
if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

// Mengambil data pesanan
$stmt = $pdo->query(
    "SELECT * FROM orders ORDER BY created_at DESC"
);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Menghitung jumlah pesanan
$totalOrders = count($orders);
$pendingOrders = 0;
$processingOrders = 0;
$completedOrders = 0;

foreach ($orders as $order) {
    if ($order["status"] === "Menunggu") {
        $pendingOrders++;
    } elseif ($order["status"] === "Diproses") {
        $processingOrders++;
    } elseif ($order["status"] === "Selesai") {
        $completedOrders++;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Admin | Veloura Skin</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: 'Segoe UI', Arial, sans-serif;
    background: #fff6fa;
    color: #665463;
}

/* HEADER */
header {
    background: linear-gradient(120deg, #e99cbd, #c9a9df);
    color: white;
    padding: 22px 5%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    box-shadow: 0 4px 15px #e8cbd9;
}

header h2 {
    margin: 0;
    letter-spacing: 1px;
}

.header-right {
    display: flex;
    align-items: center;
    gap: 15px;
}

.logout {
    color: white;
    text-decoration: none;
    background: #bd7099;
    padding: 10px 17px;
    border-radius: 20px;
    transition: 0.2s;
}

.logout:hover {
    background: #a95b85;
}

/* CONTAINER */
.container {
    max-width: 1400px;
    margin: auto;
    padding: 30px 5%;
}

.welcome {
    margin-bottom: 25px;
}

.welcome h2 {
    color: #c16f9c;
    margin-bottom: 6px;
    font-size: 26px;
}

.welcome p {
    color: #958394;
}

/* SUMMARY */
.summary {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
    margin-bottom: 30px;
}

.summary-card {
    padding: 22px;
    border-radius: 18px;
    background: white;
    box-shadow: 0 5px 18px rgba(190, 145, 170, 0.12);
    border: 1px solid #f8e5ee;
    transition: 0.2s;
}

.summary-card:hover {
    transform: translateY(-4px);
}

.summary-card p {
    margin: 0;
    color: #978797;
    font-size: 14px;
}

.summary-card h2 {
    font-size: 30px;
    margin: 12px 0 0;
    color: #bd78a1;
}

.card-blue h2 {
    color: #79a9cc;
}

.card-purple h2 {
    color: #a58acb;
}

.card-green h2 {
    color: #78ad9b;
}

/* TABLE */
.table-box {
    background: white;
    padding: 25px;
    border-radius: 20px;
    box-shadow: 0 5px 20px rgba(190, 145, 170, 0.12);
    border: 1px solid #f8e5ee;
}

.table-title {
    color: #bd78a1;
    margin-top: 0;
    margin-bottom: 20px;
}

.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1050px;
}

th {
    background: #fce7f0;
    color: #a75f83;
    font-size: 13px;
    font-weight: 600;
}

th, td {
    padding: 15px 12px;
    text-align: left;
    border-bottom: 1px solid #f5eaf0;
    vertical-align: middle;
}

td {
    font-size: 13px;
}

tbody tr:hover {
    background: #fff9fc;
}

/* STATUS */
.status {
    display: inline-block;
    padding: 7px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.status-menunggu {
    background: #fff0cc;
    color: #ae812b;
}

.status-diproses {
    background: #e5f2ff;
    color: #548bb9;
}

.status-selesai {
    background: #e3f5eb;
    color: #579879;
}

/* FORM UBAH STATUS */
.status-form {
    display: flex;
    flex-direction: column;
    gap: 8px;
    min-width: 145px;
}

.status-form select {
    padding: 9px;
    border: 1px solid #e8c9d9;
    border-radius: 9px;
    background: #fffafd;
    color: #725c70;
    outline: none;
}

.status-form button {
    border: none;
    padding: 9px;
    border-radius: 9px;
    background: #d98eb4;
    color: white;
    cursor: pointer;
    font-weight: bold;
}

.status-form button:hover {
    background: #c477a0;
}

/* DETAIL */
.detail-link {
    display: inline-block;
    text-decoration: none;
    background: #e5efff;
    color: #648eb8;
    padding: 9px 12px;
    border-radius: 9px;
    font-weight: bold;
}

.detail-link:hover {
    background: #d5e5fa;
}

.empty {
    text-align: center;
    padding: 35px;
    color: #a18fa0;
}

.footer {
    text-align: center;
    padding: 25px;
    color: #aa96a7;
    font-size: 12px;
}

/* RESPONSIVE */
@media (max-width: 900px) {
    .summary {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 500px) {
    .summary {
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    .summary-card {
        padding: 15px;
    }

    .summary-card h2 {
        font-size: 24px;
    }

    .container {
        padding: 22px 15px;
    }

    .table-box {
        padding: 15px;
    }

    header {
        padding: 18px;
    }
}
</style>
</head>

<body>

<header>
    <h2>VELOURA SKIN ♡ ADMIN</h2>

    <div class="header-right">
        <span>
            Halo, <?= htmlspecialchars($_SESSION["admin_username"]) ?>!
        </span>

        <a href="logout.php" class="logout">Logout ↗</a>
    </div>
</header>

<div class="container">

    <div class="welcome">
        <h2>Welcome Back, Admin! ♡</h2>
        <p>Kelola pesanan pelanggan Veloura Skin dengan mudah.</p>
    </div>

    <!-- RINGKASAN PESANAN -->
    <div class="summary">

        <div class="summary-card">
            <p>♡ Total Pesanan</p>
            <h2><?= $totalOrders ?></h2>
        </div>

        <div class="summary-card">
            <p>◷ Menunggu</p>
            <h2><?= $pendingOrders ?></h2>
        </div>

        <div class="summary-card card-blue">
            <p>✧ Diproses</p>
            <h2><?= $processingOrders ?></h2>
        </div>

        <div class="summary-card card-green">
            <p>✓ Selesai</p>
            <h2><?= $completedOrders ?></h2>
        </div>

    </div>

    <!-- DAFTAR PESANAN -->
    <div class="table-box">

        <h3 class="table-title">♡ Daftar Pesanan Pelanggan</h3>

        <?php if (empty($orders)): ?>

            <p class="empty">
                Belum ada pesanan pelanggan.
            </p>

        <?php else: ?>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>No. Pesanan</th>
                        <th>Nama</th>
                        <th>No. HP</th>
                        <th>Alamat</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Ubah Status</th>
                        <th>Tanggal</th>
                        <th>Detail</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach ($orders as $order): ?>

                    <?php
                    $statusClass = "status-menunggu";

                    if ($order["status"] === "Diproses") {
                        $statusClass = "status-diproses";
                    } elseif ($order["status"] === "Selesai") {
                        $statusClass = "status-selesai";
                    }
                    ?>

                    <tr>

                        <td>
                            #<?= (int)$order["id"] ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($order["customer_name"]) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($order["phone"]) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($order["address"]) ?>
                        </td>

                        <td>
                            Rp<?= number_format(
                                (float)$order["total_price"],
                                0,
                                ",",
                                "."
                            ) ?>
                        </td>

                        <td>
                            <span class="status <?= $statusClass ?>">
                                <?= htmlspecialchars($order["status"]) ?>
                            </span>
                        </td>

                        <td>

                            <form
                                action="update_status.php"
                                method="POST"
                                class="status-form"
                            >

                                <input
                                    type="hidden"
                                    name="order_id"
                                    value="<?= (int)$order["id"] ?>"
                                >

                                <select name="status" required>

                                    <option value="Menunggu"
                                        <?= $order["status"] === "Menunggu" ? "selected" : "" ?>>
                                        Menunggu
                                    </option>

                                    <option value="Diproses"
                                        <?= $order["status"] === "Diproses" ? "selected" : "" ?>>
                                        Diproses
                                    </option>

                                    <option value="Selesai"
                                        <?= $order["status"] === "Selesai" ? "selected" : "" ?>>
                                        Selesai
                                    </option>

                                </select>

                                <button type="submit">
                                    Simpan Status
                                </button>

                            </form>

                        </td>

                        <td>
                            <?= htmlspecialchars($order["created_at"]) ?>
                        </td>

                        <td>
                            <a
                                href="detail_pesanan.php?id=<?= (int)$order["id"] ?>"
                                class="detail-link"
                            >
                                Lihat Detail
                            </a>
                        </td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

        <?php endif; ?>

    </div>

</div>

<div class="footer">
    © 2026 Veloura Skin · Your Beauty, Our Priority ♡
</div>

</body>
</html>