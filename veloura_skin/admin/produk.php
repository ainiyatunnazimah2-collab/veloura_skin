<?php
session_start();
require_once "../config.php";

// Memastikan admin sudah login
if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

// Mengambil seluruh data produk
$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manajemen Produk | Veloura Skin</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #fff0f5, #edf5ff);
            color: #55465b;
            padding: 25px 15px;
            margin: 0;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(180, 130, 170, 0.12);
        }

        h2 {
            color: #d77fa5;
            margin-top: 0;
        }

        .description {
            color: #897b91;
            margin-bottom: 25px;
        }

        .button {
            display: inline-block;
            background: #e78eae;
            color: white;
            padding: 11px 16px;
            text-decoration: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: bold;
            margin: 3px;
        }

        .button:hover {
            background: #d66b91;
        }

        .back-button {
            background: #a9c7ed;
        }

        .back-button:hover {
            background: #87addd;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
            min-width: 650px;
        }

        th, td {
            padding: 14px;
            border-bottom: 1px solid #f1e5ed;
            text-align: left;
        }

        th {
            background: #ffe8f1;
            color: #9d6280;
        }

        tr:hover {
            background: #fffafd;
        }

        img {
            width: 65px;
            height: 65px;
            object-fit: contain;
            border-radius: 10px;
            background: #faf5ff;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #999;
        }

        @media (max-width: 600px) {
            .container {
                padding: 18px;
            }

            h2 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h2>♡ VELOURA SKIN</h2>

    <p class="description">
        Manajemen Produk — Kelola katalog produk toko kamu di sini.
    </p>

    <a href="dashboard.php" class="button back-button">
        Kembali ke Dashboard
    </a>

    <a href="tambah_produk.php" class="button">
        + Tambah Produk
    </a>

    <div class="table-wrapper">

        <table>

            <tr>
                <th>ID</th>
                <th>Gambar</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>

            <?php if (count($products) > 0): ?>

                <?php foreach ($products as $product): ?>

                <tr>

                    <td>
                        <?= (int)$product["id"] ?>
                    </td>

                    <td>
                        <img
                            src="../assets/<?= htmlspecialchars($product["image"]) ?>"
                            alt="Gambar produk">
                    </td>

                    <td>
                        <?= htmlspecialchars($product["name"]) ?>
                    </td>

                    <td>
                        Rp<?= number_format(
                            (float)$product["price"], 0, ",", "."
                        ) ?>
                    </td>

                    <td>
                        <?= (int)$product["stock"] ?>
                    </td>

                    <td>
                        <a
                            href="edit_produk.php?id=<?= (int)$product['id'] ?>"
                            class="button">
                            Edit Produk
                        </a>
                    </td>

                </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="6" class="empty">
                        Belum ada produk.
                    </td>
                </tr>

            <?php endif; ?>

        </table>

    </div>

</div>

</body>
</html>