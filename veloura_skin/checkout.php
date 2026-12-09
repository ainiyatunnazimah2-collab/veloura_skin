<?php
session_start();
require_once "config.php";

// Jika keranjang kosong, kembali ke keranjang
if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

// Mengambil produk dari database
$ids = array_keys($_SESSION['cart']);
$placeholders = implode(',', array_fill(0, count($ids), '?'));

$stmt = $pdo->prepare(
    "SELECT * FROM products WHERE id IN ($placeholders)"
);
$stmt->execute($ids);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Menghitung total berdasarkan database
$total = 0;

foreach ($products as $product) {
    $id = (int)$product['id'];
    $quantity = (int)$_SESSION['cart'][$id];
    $total += (float)$product['price'] * $quantity;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Checkout | Veloura Skin</title>

    <link rel="stylesheet" href="style.css">

    <style>
        .checkout-page {
            max-width: 950px;
            margin: 40px auto;
            padding: 20px;
        }

        .checkout-title {
            text-align: center;
            color: #c8759b;
            margin-bottom: 30px;
        }

        .checkout-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
        }

        .checkout-box {
            background: white;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 4px 18px rgba(170,120,145,.10);
        }

        .checkout-box h2 {
            color: #bd7598;
            font-size: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 17px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-weight: 700;
            color: #75566a;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #efd5e1;
            border-radius: 10px;
            font-family: inherit;
            font-size: 14px;
            outline: none;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #d987ae;
        }

        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid #f5e7ee;
            font-size: 14px;
        }

        .summary-total {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-top: 20px;
            font-size: 19px;
            font-weight: 800;
            color: #c8759b;
        }

        .checkout-submit {
            width: 100%;
            margin-top: 22px;
            padding: 14px;
            border: none;
            border-radius: 25px;
            background: #d987ae;
            color: white;
            font-family: inherit;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
        }

        .checkout-submit:hover {
            background: #bd6590;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #bd7598;
            text-decoration: none;
        }

        @media(max-width: 650px) {
            .checkout-layout {
                grid-template-columns: 1fr;
            }

            .checkout-page {
                margin: 20px auto;
                padding: 14px;
            }
        }
    </style>
</head>

<body>

<header class="header">
    <a href="index.php" class="logo">
        <img src="assets/logo vs.jpeg" alt="Veloura Skin">
        <span>VELOURA <small>SKIN</small></span>
    </a>

    <a href="cart.php" class="cart-button">
        🛒 Keranjang
    </a>
</header>

<main class="checkout-page">

    <a href="cart.php" class="back-link">
        ← Kembali ke Keranjang
    </a>

    <h1 class="checkout-title">♡ Checkout Pesanan ♡</h1>

    <div class="checkout-layout">

        <!-- FORM DATA PELANGGAN -->
        <section class="checkout-box">

            <h2>Data Penerima</h2>

            <form action="process_order.php" method="POST">

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input
                        type="text"
                        name="customer_name"
                        placeholder="Masukkan nama lengkap"
                        maxlength="150"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Nomor WhatsApp</label>
                    <input
                        type="tel"
                        name="phone"
                        placeholder="Contoh: 081234567890"
                        maxlength="30"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Alamat Lengkap</label>
                    <textarea
                        name="address"
                        placeholder="Nama jalan, nomor rumah, desa, kecamatan, kota/kabupaten, dan kode pos"
                        required
                    ></textarea>
                </div>

                <div class="form-group">
                    <label>Catatan Pesanan (Opsional)</label>
                    <textarea
                        name="notes"
                        placeholder="Contoh: Mohon dikemas dengan rapi"
                    ></textarea>
                </div>

                <button type="submit" class="checkout-submit">
                    Buat Pesanan ♡
                </button>

            </form>

        </section>

        <!-- RINGKASAN PESANAN -->
        <section class="checkout-box">

            <h2>Ringkasan Pesanan</h2>

            <?php foreach ($products as $product): ?>

                <?php
                    $id = (int)$product['id'];
                    $quantity = (int)$_SESSION['cart'][$id];
                    $subtotal = (float)$product['price'] * $quantity;
                ?>

                <div class="summary-item">

                    <div>
                        <strong>
                            <?php echo htmlspecialchars($product['name']); ?>
                        </strong>

                        <p>
                            <?php echo $quantity; ?> × Rp<?php echo number_format($product['price'], 0, ',', '.'); ?>
                        </p>
                    </div>

                    <strong>
                        Rp<?php echo number_format($subtotal, 0, ',', '.'); ?>
                    </strong>

                </div>

            <?php endforeach; ?>

            <div class="summary-total">
                <span>Total Belanja</span>

                <span>
                    Rp<?php echo number_format($total, 0, ',', '.'); ?>
                </span>
            </div>

            <p style="font-size:12px; color:#9b8792; margin-top:15px;">
                Total ini merupakan jumlah harga produk.
                Biaya pengiriman belum dihitung.
            </p>

        </section>

    </div>

</main>
<?php include __DIR__ . "/includes/luvie-widget.php"; ?>

</body>
</html>