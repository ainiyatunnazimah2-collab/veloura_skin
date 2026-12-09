<?php
session_start();
require_once "config.php";

// Pastikan pelanggan mengirim formulir checkout
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: checkout.php");
    exit;
}

// Pastikan keranjang tidak kosong
if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

// Mengambil data pelanggan
$name = trim($_POST['customer_name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');
$notes = trim($_POST['notes'] ?? '');

if (
    $name === '' ||
    $phone === '' ||
    $address === '' ||
    strlen($name) > 150 ||
    strlen($phone) > 30
) {
    die("Data pelanggan belum lengkap atau tidak valid. Silakan kembali dan periksa formulir.");
}

try {

    $pdo->beginTransaction();

    $total = 0;
    $orderItems = [];

    // Periksa harga dan stok langsung dari database
    foreach ($_SESSION['cart'] as $productId => $quantity) {

        $productId = (int)$productId;
        $quantity = (int)$quantity;

        if ($productId <= 0 || $quantity <= 0) {
            throw new Exception("Data produk tidak valid.");
        }

        $stmt = $pdo->prepare(
            "SELECT id, name, price, stock
             FROM products
             WHERE id = ?
             FOR UPDATE"
        );

        $stmt->execute([$productId]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$product) {
            throw new Exception("Ada produk yang tidak ditemukan.");
        }

        if ($quantity > (int)$product['stock']) {
            throw new Exception(
                "Stok produk " . $product['name'] . " tidak mencukupi."
            );
        }

        $price = (float)$product['price'];
        $subtotal = $price * $quantity;

        $total += $subtotal;

        $orderItems[] = [
            'id' => $productId,
            'name' => $product['name'],
            'price' => $price,
            'quantity' => $quantity,
            'subtotal' => $subtotal
        ];
    }

    // Simpan pesanan utama
    $stmt = $pdo->prepare(
        "INSERT INTO orders
        (customer_name, phone, address, notes, total_price, status)
        VALUES (?, ?, ?, ?, ?, ?)"
    );

    $stmt->execute([
        $name,
        $phone,
        $address,
        $notes,
        $total,
        'Menunggu'
    ]);

    $orderId = $pdo->lastInsertId();

    // Simpan rincian produk yang dipesan
    $itemStmt = $pdo->prepare(
        "INSERT INTO order_items
        (order_id, product_id, product_name, price, quantity, subtotal)
        VALUES (?, ?, ?, ?, ?, ?)"
    );

    $stockStmt = $pdo->prepare(
        "UPDATE products
         SET stock = stock - ?
         WHERE id = ? AND stock >= ?"
    );

    foreach ($orderItems as $item) {

        $itemStmt->execute([
            $orderId,
            $item['id'],
            $item['name'],
            $item['price'],
            $item['quantity'],
            $item['subtotal']
        ]);

        $stockStmt->execute([
            $item['quantity'],
            $item['id'],
            $item['quantity']
        ]);

        if ($stockStmt->rowCount() !== 1) {
            throw new Exception("Stok produk berubah. Silakan ulangi pesanan.");
        }
    }

    // Simpan semua perubahan
    $pdo->commit();

    // Kosongkan keranjang setelah pesanan berhasil
    $_SESSION['cart'] = [];

    // Simpan informasi pesanan untuk halaman berhasil
    $_SESSION['last_order_id'] = $orderId;

    header("Location: success.php");
    exit;

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());

    http_response_code(400);

    echo "<h2>Pesanan belum berhasil diproses</h2>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo '<a href="checkout.php">Kembali ke Checkout</a>';
}
?>