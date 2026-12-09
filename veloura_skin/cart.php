<?php
session_start();
require_once "config.php";

// Membuat keranjang jika belum tersedia
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Proses keranjang
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? 'add';
    $product_id = (int)($_POST['product_id'] ?? 0);

    // Menambahkan produk
    if ($action === 'add' && $product_id > 0) {

        $stmt = $pdo->prepare(
            "SELECT id, stock FROM products WHERE id = ?"
        );
        $stmt->execute([$product_id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($product && (int)$product['stock'] > 0) {
            $current = $_SESSION['cart'][$product_id] ?? 0;

            if ($current < (int)$product['stock']) {
                $_SESSION['cart'][$product_id] = $current + 1;
            }
        }
    }

    // Mengubah jumlah produk
    if ($action === 'update' && $product_id > 0) {

        $quantity = max(1, (int)($_POST['quantity'] ?? 1));

        $stmt = $pdo->prepare(
            "SELECT stock FROM products WHERE id = ?"
        );
        $stmt->execute([$product_id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($product && $quantity <= (int)$product['stock']) {
            $_SESSION['cart'][$product_id] = $quantity;
        }
    }

    // Menghapus produk
    if ($action === 'remove' && $product_id > 0) {
        unset($_SESSION['cart'][$product_id]);
    }

    header("Location: cart.php");
    exit;
}

// Mengambil data produk
$cartProducts = [];
$total = 0;

if (!empty($_SESSION['cart'])) {

    $ids = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));

    $stmt = $pdo->prepare(
        "SELECT * FROM products WHERE id IN ($placeholders)"
    );
    $stmt->execute($ids);

    $cartProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Menghitung total
foreach ($cartProducts as $product) {
    $id = (int)$product['id'];
    $quantity = (int)$_SESSION['cart'][$id];
    $total += (float)$product['price'] * $quantity;
}

$totalItems = array_sum($_SESSION['cart']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Keranjang Belanja | Veloura Skin</title>

<link rel="stylesheet" href="style.css">

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    background: #fff8fb;
    font-family: 'DM Sans', sans-serif;
    color: #75566a;
}

/* HEADER */

.header {
    width: 100%;
    min-height: 85px;
    padding: 15px 7%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: rgba(255,255,255,.95);
    box-shadow: 0 3px 20px rgba(180,120,150,.08);
    position: relative;
    z-index: 10;
}

.logo {
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
    color: #bd7598;
    font-size: 21px;
    font-weight: 700;
    letter-spacing: 2px;
}

.logo img {
    width: 48px;
    height: 48px;
    object-fit: contain;
    border-radius: 50%;
}

.logo small {
    display: block;
    font-size: 10px;
    letter-spacing: 5px;
    color: #d6a0ba;
}

.cart-button {
    text-decoration: none;
    background: #f9e5ee;
    color: #b86d91;
    padding: 11px 23px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 700;
    transition: .3s;
}

.cart-button:hover {
    background: #edc8da;
    transform: translateY(-2px);
}

/* MAIN */

.cart-page {
    max-width: 1050px;
    margin: 45px auto;
    padding: 0 22px 60px;
}

.back-button {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #bd829f;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 30px;
}

.back-button:hover {
    color: #a8587e;
}

/* TITLE */

.cart-heading {
    text-align: center;
    margin-bottom: 38px;
}

.cart-heading .eyebrow {
    color: #d59ab5;
    font-size: 11px;
    letter-spacing: 4px;
    font-weight: 700;
    text-transform: uppercase;
}

.cart-title {
    font-family: 'Playfair Display', serif;
    font-size: 38px;
    color: #bd7598;
    margin: 10px 0;
}

.cart-heading p {
    color: #a58c9b;
    font-size: 13px;
}

/* CART ITEM */

.cart-item {
    display: flex;
    align-items: center;
    gap: 25px;
    background: white;
    padding: 22px;
    margin-bottom: 17px;
    border: 1px solid #f6e5ed;
    border-radius: 22px;
    box-shadow: 0 7px 25px rgba(180,120,150,.07);
    transition: .3s;
}

.cart-item:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(180,120,150,.12);
}

.product-image {
    width: 125px;
    height: 125px;
    flex-shrink: 0;
    background: linear-gradient(145deg, #fff0f6, #f8f0ff);
    border-radius: 17px;
    display: flex;
    justify-content: center;
    align-items: center;
    overflow: hidden;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 8px;
}

.cart-detail {
    flex: 1;
    min-width: 0;
}

.product-label {
    display: inline-block;
    background: #fff0f6;
    color: #c47d9e;
    padding: 5px 11px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    margin-bottom: 8px;
}

.cart-detail h3 {
    color: #765568;
    font-family: 'Playfair Display', serif;
    font-size: 19px;
    margin: 0 0 9px;
}

.product-price {
    color: #b9809d;
    font-size: 13px;
    margin: 0 0 12px;
}

.subtotal {
    font-size: 13px;
    color: #987e8e;
    margin-bottom: 15px;
}

.subtotal strong {
    color: #bd7598;
}

/* QUANTITY */

.cart-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 9px;
}

.quantity-form {
    display: flex;
    align-items: center;
    gap: 8px;
}

.quantity-input {
    width: 65px;
    height: 36px;
    text-align: center;
    border: 1px solid #edccdc;
    background: #fffafd;
    border-radius: 10px;
    color: #795b6d;
    outline: none;
    font-family: inherit;
}

.quantity-input:focus {
    border-color: #d987ae;
}

.small-button {
    padding: 9px 16px;
    border: none;
    border-radius: 20px;
    background: #f4dce8;
    color: #a65e81;
    cursor: pointer;
    font-family: inherit;
    font-size: 11px;
    font-weight: 700;
    transition: .3s;
}

.small-button:hover {
    background: #eac1d5;
}

.remove-button {
    background: #fff0f0;
    color: #c2747b;
}

.remove-button:hover {
    background: #fbdada;
}

/* SUMMARY */

.cart-summary {
    background: linear-gradient(135deg, #fff0f6, #f5efff);
    border: 1px solid #f1dfeb;
    border-radius: 24px;
    padding: 28px;
    margin-top: 28px;
    box-shadow: 0 8px 25px rgba(180,120,150,.08);
}

.summary-top {
    margin-bottom: 20px;
}

.summary-top h3 {
    font-family: 'Playfair Display', serif;
    font-size: 20px;
    color: #95627e;
    margin: 0 0 5px;
}

.summary-top p {
    font-size: 12px;
    color: #a78d9d;
    margin: 0;
}

.cart-total {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 19px 0;
    border-top: 1px dashed #e4c5d7;
    border-bottom: 1px dashed #e4c5d7;
    font-size: 16px;
    font-weight: 700;
    color: #8b687d;
}

.total-price {
    color: #bd7598;
    font-size: 23px;
}

.checkout-button {
    display: block;
    text-align: center;
    text-decoration: none;
    background: linear-gradient(100deg, #d987ae, #bd83b5);
    color: white;
    padding: 15px;
    border-radius: 30px;
    margin-top: 22px;
    font-size: 14px;
    font-weight: 700;
    box-shadow: 0 6px 15px rgba(190,120,160,.20);
    transition: .3s;
}

.checkout-button:hover {
    transform: translateY(-3px);
    box-shadow: 0 9px 20px rgba(190,120,160,.28);
}

.summary-note {
    text-align: center;
    color: #a58b9a;
    font-size: 11px;
    margin: 15px 0 0;
}

/* EMPTY CART */

.empty-cart {
    text-align: center;
    padding: 65px 20px;
    background: white;
    border: 1px solid #f4e2eb;
    border-radius: 25px;
    box-shadow: 0 8px 25px rgba(180,120,150,.07);
}

.empty-icon {
    width: 85px;
    height: 85px;
    margin: 0 auto 20px;
    border-radius: 50%;
    background: #fff0f6;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 38px;
}

.empty-cart h2 {
    font-family: 'Playfair Display', serif;
    color: #bd7598;
    font-size: 25px;
}

.empty-cart p {
    color: #a58c9b;
    font-size: 13px;
    margin-bottom: 25px;
}

.main-button {
    display: inline-block;
    text-decoration: none;
    background: #d987ae;
    color: white;
    padding: 13px 27px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 700;
    transition: .3s;
}

.main-button:hover {
    background: #bd7598;
    transform: translateY(-2px);
}

/* FOOTER */

.cart-footer {
    text-align: center;
    padding: 20px;
    color: #b99bab;
    font-size: 11px;
    letter-spacing: 1px;
}

/* RESPONSIVE */

@media(max-width: 650px) {

    .header {
        padding: 13px 5%;
        min-height: 72px;
    }

    .logo {
        font-size: 16px;
        gap: 8px;
    }

    .logo img {
        width: 40px;
        height: 40px;
    }

    .cart-button {
        padding: 9px 14px;
        font-size: 11px;
    }

    .cart-page {
        margin: 30px auto;
        padding: 0 15px 40px;
    }

    .cart-title {
        font-size: 30px;
    }

    .cart-item {
        gap: 13px;
        padding: 13px;
        border-radius: 17px;
        align-items: flex-start;
    }

    .product-image {
        width: 90px;
        height: 100px;
        border-radius: 13px;
    }

    .cart-detail h3 {
        font-size: 15px;
    }

    .product-price,
    .subtotal {
        font-size: 11px;
    }

    .cart-actions {
        gap: 7px;
    }

    .quantity-form {
        gap: 5px;
    }

    .quantity-input {
        width: 48px;
        height: 33px;
    }

    .small-button {
        padding: 8px 11px;
        font-size: 10px;
    }

    .cart-summary {
        padding: 20px;
        border-radius: 19px;
    }

    .cart-total {
        font-size: 13px;
    }

    .total-price {
        font-size: 18px;
    }

    .empty-cart {
        padding: 45px 15px;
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

    <a href="index.php#produk" class="cart-button">
        ← Lanjut Belanja
    </a>

</header>

<main class="cart-page">

    <a href="index.php" class="back-button">
        ← Kembali ke Homepage
    </a>

    <div class="cart-heading">
        <div class="eyebrow">YOUR BEAUTY, OUR PRIORITY</div>
        <h1 class="cart-title">♡ My Shopping Cart ♡</h1>
        <p>Produk pilihanmu siap menemani perawatan kulitmu.</p>
    </div>

    <?php if (empty($cartProducts)): ?>

        <div class="empty-cart">

            <div class="empty-icon">🛍️</div>

            <h2>Keranjangmu masih kosong</h2>

            <p>
                Sepertinya kamu belum memilih produk.
                Yuk, temukan skincare favoritmu!
            </p>

            <a href="index.php#produk" class="main-button">
                Mulai Belanja ♡
            </a>

        </div>

    <?php else: ?>

        <?php foreach ($cartProducts as $product): ?>

            <?php
                $id = (int)$product['id'];
                $quantity = (int)$_SESSION['cart'][$id];
                $subtotal = (float)$product['price'] * $quantity;
            ?>

            <div class="cart-item">

                <div class="product-image">
                    <img
                        src="assets/<?php echo htmlspecialchars(basename($product['image'])); ?>"
                        alt="<?php echo htmlspecialchars($product['name']); ?>"
                    >
                </div>

                <div class="cart-detail">

                    <span class="product-label">
                        VELOURA SKIN PRODUCT
                    </span>

                    <h3>
                        <?php echo htmlspecialchars($product['name']); ?>
                    </h3>

                    <p class="product-price">
                        Rp<?php echo number_format($product['price'], 0, ',', '.'); ?>
                    </p>

                    <p class="subtotal">
                        Subtotal:
                        <strong>
                            Rp<?php echo number_format($subtotal, 0, ',', '.'); ?>
                        </strong>
                    </p>

                    <div class="cart-actions">

                        <form method="POST" action="cart.php" class="quantity-form">

                            <input type="hidden" name="action" value="update">

                            <input type="hidden" name="product_id" value="<?php echo $id; ?>">

                            <input
                                class="quantity-input"
                                type="number"
                                name="quantity"
                                value="<?php echo $quantity; ?>"
                                min="1"
                                max="<?php echo (int)$product['stock']; ?>"
                                required
                            >

                            <button class="small-button" type="submit">
                                Update
                            </button>

                        </form>

                        <form method="POST" action="cart.php">

                            <input type="hidden" name="action" value="remove">

                            <input type="hidden" name="product_id" value="<?php echo $id; ?>">

                            <button class="small-button remove-button" type="submit">
                                Hapus
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

        <div class="cart-summary">

            <div class="summary-top">
                <h3>Order Summary ♡</h3>
                <p>
                    <?php echo (int)$totalItems; ?> produk dalam keranjangmu
                </p>
            </div>

            <div class="cart-total">

                <span>Total Belanja</span>

                <span class="total-price">
                    Rp<?php echo number_format($total, 0, ',', '.'); ?>
                </span>

            </div>

            <a href="checkout.php" class="checkout-button">
                Lanjut ke Checkout ♡ →
            </a>

            <p class="summary-note">
                Thank you for shopping with Veloura Skin!
            </p>

        </div>

    <?php endif; ?>

</main>

<footer class="cart-footer">
    © 2026 VELOURA SKIN · YOUR BEAUTY, OUR PRIORITY
</footer>

<?php include __DIR__ . "/includes/luvie-widget.php"; ?>

</body>
</html>