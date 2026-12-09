<?php
require_once "config.php";

// Mengambil ID produk
$product_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Jika ID tersedia, tampilkan detail produk
if ($product_id > 0) {

    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        die("Produk tidak ditemukan.");
    }

    // Mengambil rata-rata rating
    $stmtRating = $pdo->prepare("
        SELECT AVG(rating) AS average_rating, COUNT(*) AS total_reviews
        FROM reviews
        WHERE product_id = ?
    ");
    $stmtRating->execute([$product_id]);
    $ratingData = $stmtRating->fetch(PDO::FETCH_ASSOC);

    $averageRating = $ratingData['average_rating'] ?? 0;
    $totalReviews = $ratingData['total_reviews'] ?? 0;

    // Mengambil ulasan
    $stmtReviews = $pdo->prepare("
        SELECT * FROM reviews
        WHERE product_id = ?
        ORDER BY created_at DESC
    ");
    $stmtReviews->execute([$product_id]);
    $reviews = $stmtReviews->fetchAll(PDO::FETCH_ASSOC);

} else {

    // Menampilkan semua produk
    $query = $pdo->query("SELECT * FROM products ORDER BY id DESC");
    $products = $query->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Produk | Veloura Skin</title>

<style>
* {
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #fff3f8;
    margin: 0;
    padding: 25px;
    color: #604b58;
}

h1 {
    text-align: center;
    color: #d77ca5;
}

.subtitle {
    text-align: center;
    margin-bottom: 30px;
}

.produk-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px;
}

.produk {
    background: white;
    width: 240px;
    padding: 15px;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 3px 10px #ead5df;
}

.produk img {
    width: 100%;
    height: 180px;
    object-fit: contain;
}

.harga {
    color: #d77ca5;
    font-weight: bold;
}

.tombol {
    display: inline-block;
    background: #d77ca5;
    color: white;
    padding: 10px 18px;
    border-radius: 20px;
    text-decoration: none;
    margin-top: 10px;
}

.tombol:hover {
    background: #bd648d;
}

.detail {
    max-width: 750px;
    margin: 25px auto;
    padding: 25px;
    background: white;
    border-radius: 18px;
    box-shadow: 0 3px 12px #ead5df;
}

.detail img {
    display: block;
    width: 100%;
    max-width: 300px;
    height: 250px;
    object-fit: contain;
    margin: auto;
}

.rating {
    color: #e5a52e;
    font-size: 21px;
}

.review {
    background: #fff5f9;
    padding: 15px;
    margin-top: 12px;
    border-radius: 12px;
}

.review-form input,
.review-form textarea,
.review-form select {
    width: 100%;
    padding: 12px;
    margin: 8px 0;
    border: 1px solid #edc9da;
    border-radius: 9px;
    font-family: Arial;
}

.review-form button {
    background: #d77ca5;
    color: white;
    border: none;
    padding: 12px 22px;
    border-radius: 20px;
    cursor: pointer;
}

a {
    color: #c76f99;
}
</style>
</head>

<body>

<h1>VELOURA SKIN</h1>
<p class="subtitle">your beauty, our priority ♡</p>

<?php if ($product_id > 0): ?>

<div class="detail">

    <img
        src="assets/<?php echo htmlspecialchars($product['image']); ?>"
        alt="Foto produk"
    >

    <h2><?php echo htmlspecialchars($product['name']); ?></h2>

    <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>

    <h3 class="harga">
        Rp<?php echo number_format($product['price'], 0, ',', '.'); ?>
    </h3>

    <p>Stok: <?php echo (int)$product['stock']; ?></p>

    <hr>

    <h2>⭐ Rating dan Ulasan</h2>

    <div class="rating">
        <?php
        $roundedRating = (int) round($averageRating);
        echo str_repeat("★", $roundedRating);
        echo str_repeat("☆", 5 - $roundedRating);
        ?>
        (<?php echo number_format((float)$averageRating, 1); ?>/5)
    </div>

    <p><?php echo (int)$totalReviews; ?> ulasan pelanggan</p>

    <h3>Ulasan Pelanggan</h3>

    <?php if ($reviews): ?>

        <?php foreach ($reviews as $review): ?>
            <div class="review">

                <strong>
                    <?php echo htmlspecialchars($review['customer_name']); ?>
                </strong>

                <div class="rating">
                    <?php
                    echo str_repeat("★", (int)$review['rating']);
                    echo str_repeat("☆", 5 - (int)$review['rating']);
                    ?>
                </div>

                <p>
                    <?php echo nl2br(htmlspecialchars($review['comment'])); ?>
                </p>

                <small>
                    <?php echo htmlspecialchars($review['created_at']); ?>
                </small>

            </div>
        <?php endforeach; ?>

    <?php else: ?>

        <p>Belum ada ulasan untuk produk ini.</p>

    <?php endif; ?>

    <br>
    <a href="produk.php">← Kembali ke semua produk</a>

</div>

<?php else: ?>

<div class="produk-container">

    <?php foreach ($products as $product): ?>

        <div class="produk">

            <img
                src="assets/<?php echo htmlspecialchars($product['image']); ?>"
                alt="Foto produk"
            >

            <h3><?php echo htmlspecialchars($product['name']); ?></h3>

            <p><?php echo htmlspecialchars($product['description']); ?></p>

            <p class="harga">
                Rp<?php echo number_format($product['price'], 0, ',', '.'); ?>
            </p>

            <p>Stok: <?php echo (int)$product['stock']; ?></p>

            <a class="tombol"
               href="produk.php?id=<?php echo (int)$product['id']; ?>">
                Lihat Detail
            </a>

        </div>

    <?php endforeach; ?>

</div>

<?php endif; ?>

</body>
</html>