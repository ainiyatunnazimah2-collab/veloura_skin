<?php
session_start();
require_once "../config.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

$orderId = (int)($_GET["id"] ?? 0);

if ($orderId <= 0) {
    die("Nomor pesanan tidak valid.");
}

// Ambil data pesanan
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$orderId]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    die("Pesanan tidak ditemukan.");
}

// Ambil detail produk pesanan
$stmt = $pdo->prepare(
    "SELECT * FROM order_items WHERE order_id = ?"
);
$stmt->execute([$orderId]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan | Veloura Skin</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff5f8;
            padding: 20px;
            color: #555;
        }

        .container {
            max-width: 850px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 15px;
        }

        h2 {
            color: #d66b91;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            background: #ffe5ee;
        }

        .total {
            text-align: right;
            font-size: 20px;
            font-weight: bold;
            color: #d66b91;
        }

        .back {
            display: inline-block;
            margin-top: 20px;
            background: #e78eae;
            color: white;
            padding: 12px 18px;
            text-decoration: none;
            border-radius: 8px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Detail Pesanan #<?= (int)$order["id"] ?></h2>

    <h3>Informasi Pelanggan</h3>

    <p>Nama: <?= htmlspecialchars($order["customer_name"]) ?></p>
    <p>No. HP: <?= htmlspecialchars($order["phone"]) ?></p>
    <p>Alamat: <?= nl2br(htmlspecialchars($order["address"])) ?></p>

    <p>Status: <?= htmlspecialchars($order["status"]) ?></p>

    <h3>Produk yang Dibeli</h3>

    <table>
        <tr>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Jumlah</th>
            <th>Subtotal</th>
        </tr>

        <?php foreach ($items as $item): ?>
        <tr>
            <td><?= htmlspecialchars($item["product_name"]) ?></td>
            <td>Rp<?= number_format((float)$item["price"], 0, ",", ".") ?></td>
            <td><?= (int)$item["quantity"] ?></td>
            <td>Rp<?= number_format((float)$item["subtotal"], 0, ",", ".") ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <p class="total">
        Total: Rp<?= number_format((float)$order["total_price"], 0, ",", ".") ?>
    </p>

    <a href="dashboard.php" class="back">Kembali ke Dashboard</a>

</div>

</body>
</html>