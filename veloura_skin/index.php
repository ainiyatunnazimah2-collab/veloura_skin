<?php
require_once "config.php";

// Mengambil kata pencarian
$search = trim($_GET['search'] ?? '');

// Mengambil kategori
$category = trim($_GET['category'] ?? '');

// Mengambil jenis pengurutan
$sort = $_GET['sort'] ?? 'terbaru';

// Mengambil daftar kategori dari database
$categoryQuery = $pdo->query("
    SELECT DISTINCT category
    FROM products
    WHERE category IS NOT NULL
    AND category != ''
    ORDER BY category ASC
");

$categories = $categoryQuery->fetchAll(PDO::FETCH_COLUMN);

// Menyiapkan kondisi pencarian
$where = [];
$params = [];

// Search nama dan deskripsi produk
if ($search !== '') {
    $where[] = "(name LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

// Filter kategori
if ($category !== '') {
    $where[] = "category = ?";
    $params[] = $category;
}

// Pengurutan produk
$orderBy = "id DESC";

if ($sort === 'termurah') {
    $orderBy = "price ASC";
} elseif ($sort === 'termahal') {
    $orderBy = "price DESC";
} elseif ($sort === 'terbaru') {
    $orderBy = "id DESC";
}

// Membuat query produk
$sql = "SELECT * FROM products";

if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

$sql .= " ORDER BY " . $orderBy;

// Menjalankan query
$query = $pdo->prepare($sql);
$query->execute($params);

$products = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Veloura Skin | Your Beauty, Our Priority</title>

<link rel="stylesheet" href="style.css">

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

<style>

/* =====================================
   GLOBAL
===================================== */

* {
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
    scroll-padding-top: 90px;
}

body {
    overflow-x: hidden;
    font-family: 'DM Sans', sans-serif;
}

::selection {
    background: #f3c6dc;
    color: #80536c;
}

/* =====================================
   HEADER
===================================== */

.header {
    position: sticky;
    top: 0;
    z-index: 1000;
    background: rgba(255,255,255,.88);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    box-shadow: 0 5px 25px rgba(190,130,165,.09);
    transition: .3s ease;
}

.logo img {
    transition: transform .5s ease;
}

.logo:hover img {
    transform: rotate(-10deg) scale(1.1);
}

.navigation a {
    position: relative;
    transition: color .3s ease;
}

.navigation a::after {
    content: "";
    position: absolute;
    bottom: -6px;
    left: 50%;
    width: 0;
    height: 2px;
    background: #d987ae;
    transform: translateX(-50%);
    transition: .3s ease;
}

.navigation a:hover::after {
    width: 100%;
}

/* =====================================
   HERO SECTION
===================================== */

.hero {
    position: relative;
    overflow: hidden;

    background: linear-gradient(
        120deg,
        #fff2f8,
        #f9f3ff,
        #fff9f0,
        #fceefa
    );

    background-size: 300% 300%;
    animation: dreamyBackground 12s ease infinite;

    border-radius: 0 0 45px 45px;
}

@keyframes dreamyBackground {
    0% {
        background-position: 0% 50%;
    }

    50% {
        background-position: 100% 50%;
    }

    100% {
        background-position: 0% 50%;
    }
}

.hero::before {
    content: "✦";
    position: absolute;
    top: 12%;
    left: 5%;
    font-size: 35px;
    color: #e7a9c8;
    animation: sparkle 3s infinite;
    pointer-events: none;
}

.hero::after {
    content: "♡";
    position: absolute;
    right: 5%;
    bottom: 12%;
    font-size: 40px;
    color: #c8b9ed;
    animation: sparkle 4s infinite;
    pointer-events: none;
}

/* Hero content */

.hero-content {
    position: relative;
    z-index: 2;
    animation: appearLeft 1s ease both;
}

.eyebrow {
    display: inline-block;
    animation: gentleFloat 3s ease-in-out infinite;
}

.hero-content h1 {
    animation: heroTextIn 1s ease both;
}

.hero-content h1 span {
    display: inline-block;
    animation: softGlow 3s ease-in-out infinite;
}

.hero-content p {
    animation: heroTextIn 1.3s ease both;
}

.hero-content .main-button {
    animation: heroTextIn 1.5s ease both;
}

/* =====================================
   LUVIE MASCOT
===================================== */

.hero-mascot {
    position: relative;
    z-index: 2;
    animation: mascotFloat 3.5s ease-in-out infinite;
}

.mascot-circle {
    position: relative;
    border-radius: 50%;
    animation: mascotTilt 5s ease-in-out infinite;
    box-shadow: 0 15px 35px rgba(190,145,205,.18);
    transition: .4s ease;
}

.mascot-circle img {
    transition: transform .5s ease, filter .5s ease;
    filter: drop-shadow(0 12px 15px rgba(190,130,165,.18));
}

.hero-mascot:hover .mascot-circle img {
    transform: scale(1.1) rotate(4deg);
    filter: drop-shadow(0 18px 20px rgba(190,130,165,.3));
}

.hero-mascot > span:not(.mascot-decoration) {
    display: inline-block;
    animation: gentleFloat 2.5s ease-in-out infinite;
}

/* Hiasan Luvie */

.mascot-decoration {
    position: absolute;
    font-size: 27px;
    color: #e9a8c8;
    pointer-events: none;
    text-shadow: 0 3px 12px rgba(220,140,180,.3);
}

.decoration-one {
    top: 8%;
    left: 5%;
    animation: orbitOne 5s ease-in-out infinite;
}

.decoration-two {
    right: 3%;
    top: 25%;
    animation: orbitTwo 4s ease-in-out infinite;
}

.decoration-three {
    bottom: 18%;
    left: 8%;
    animation: orbitOne 6s ease-in-out infinite reverse;
}

/* =====================================
   FEATURES
===================================== */

.features > div {
    transition: transform .3s ease;
    background: rgba(255,255,255,.85);
    border: 1px solid #f5dfeb;
    border-radius: 18px;
    box-shadow: 0 8px 22px rgba(190,130,165,.07);
}

.features > div:hover {
    transform: translateY(-7px);
    background: #fff0f6;
}

/* =====================================
   PRODUCT SECTION
===================================== */

.section-heading h2 {
    font-family: 'Playfair Display', serif;
    color: #bd7598;
    animation: softGlow 4s ease-in-out infinite;
}

.section-heading > span {
    letter-spacing: 3px;
    color: #d49ab5;
    font-size: 12px;
}

/* Product card */

.product-card {
    position: relative;
    overflow: hidden;
    border: 1px solid #f5e3ec;
    border-radius: 22px;
    background: white;
    transition:
        transform .4s ease,
        box-shadow .4s ease;
}

.product-card::before {
    content: "♡";
    position: absolute;
    top: 13px;
    right: 15px;
    z-index: 3;
    color: #d987ae;
    font-size: 21px;
    opacity: 0;
    transform: scale(.5);
    transition: .3s ease;
}

.product-card:hover::before {
    opacity: 1;
    transform: scale(1);
}

.product-card:hover {
    transform: translateY(-9px);
    box-shadow: 0 15px 30px rgba(180,145,190,.18);
}

/* Product image */

.product-image {
    overflow: hidden;
    background: linear-gradient(
        145deg,
        #fff3f8,
        #f7f1ff
    );
}

.product-image img {
    transition: transform .6s cubic-bezier(.2,.8,.2,1);
}

.product-card:hover .product-image img {
    transform: scale(1.1) rotate(-2deg);
}

/* Product information */

.product-info h3 {
    color: #765568;
}

.product-info .description {
    color: #9b8493;
    line-height: 1.7;
}

.product-bottom {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
}

.price {
    color: #c8759b;
}

.stock {
    color: #a58c9b;
    font-size: 12px;
}

/* Add cart button */

.add-cart-button {
    position: relative;
    overflow: hidden;
    transition: .3s ease;
}

.add-cart-button:hover:not(:disabled) {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(220,150,190,.25);
}

.add-cart-button::after {
    content: "";
    position: absolute;
    top: 0;
    left: -120%;
    width: 60%;
    height: 100%;
    background: linear-gradient(
        90deg,
        transparent,
        rgba(255,255,255,.5),
        transparent
    );
    transform: skewX(-20deg);
}

.add-cart-button:hover::after {
    left: 150%;
    transition: .7s ease;
}

/* =====================================
   ABOUT SECTION
===================================== */

.about-section {
    position: relative;
    overflow: hidden;

    background: linear-gradient(
        135deg,
        #fff0f6,
        #f5f0ff
    );

    border-radius: 35px;
    margin: 45px 5%;
    padding: 60px 25px;
    text-align: center;
}

.about-section > span {
    color: #d49ab5;
    letter-spacing: 3px;
    font-size: 12px;
}

.about-section h2 {
    font-family: 'Playfair Display', serif;
    color: #bd7598;
    animation: softGlow 4s ease-in-out infinite;
}

.about-section p {
    line-height: 1.9;
    color: #927d91;
}

/* =====================================
   FOOTER
===================================== */

.footer {
    background: #fff0f6;
    border-radius: 35px 35px 0 0;
    padding: 35px 20px;
    text-align: center;
}

.footer h2 {
    color: #bd7598;
    letter-spacing: 4px;
}

/* =====================================
   SCROLL REVEAL
===================================== */

.reveal {
    opacity: 0;
    transform: translateY(30px);
    transition:
        opacity .8s ease,
        transform .8s ease;
}

.reveal.show {
    opacity: 1;
    transform: translateY(0);
}

/* =====================================
   ANIMATIONS
===================================== */

@keyframes mascotFloat {
    0%, 100% {
        transform: translateY(0);
    }

    50% {
        transform: translateY(-16px);
    }
}

@keyframes mascotTilt {
    0%, 100% {
        rotate: -2deg;
    }

    50% {
        rotate: 2deg;
    }
}

@keyframes mascotPulse {
    0%, 100% {
        box-shadow: 0 0 0 0 rgba(217,135,174,.15);
    }

    50% {
        box-shadow: 0 0 0 15px rgba(217,135,174,0);
    }
}

@keyframes sparkle {
    0%, 100% {
        opacity: .35;
        transform: scale(.8) rotate(0deg);
    }

    50% {
        opacity: 1;
        transform: scale(1.2) rotate(20deg);
    }
}

@keyframes gentleFloat {
    0%, 100% {
        transform: translateY(0);
    }

    50% {
        transform: translateY(-5px);
    }
}

@keyframes appearLeft {
    from {
        opacity: 0;
        transform: translateX(-25px);
    }

    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes heroTextIn {
    from {
        opacity: 0;
        transform: translateY(25px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes softGlow {
    0%, 100% {
        text-shadow: 0 0 0 transparent;
    }

    50% {
        text-shadow: 0 3px 15px rgba(225,155,195,.35);
    }
}

@keyframes orbitOne {
    0%, 100% {
        transform: translate(0,0) rotate(0);
    }

    50% {
        transform: translate(10px,-15px) rotate(25deg);
    }
}

@keyframes orbitTwo {
    0%, 100% {
        transform: translateY(0) scale(1);
    }

    50% {
        transform: translateY(-13px) scale(1.2);
    }
}

/* =====================================
   RESPONSIVE
===================================== */

@media (max-width: 768px) {

    .hero {
        border-radius: 0 0 28px 28px;
    }

    .hero::before {
        font-size: 24px;
    }

    .hero::after {
        font-size: 28px;
    }

    .mascot-decoration {
        font-size: 20px;
    }

    .hero-mascot {
        margin-top: 25px;
    }

    .about-section {
        margin: 30px 15px;
        padding: 40px 18px;
    }

    .features > div {
        padding: 14px;
    }
}

/* =====================================
   REDUCED MOTION
===================================== */

@media (prefers-reduced-motion: reduce) {

    *,
    *::before,
    *::after {
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        scroll-behavior: auto !important;
    }

    .reveal {
        opacity: 1;
        transform: none;
    }
}

/* =====================================
SEARCH & FILTER VELOURA
===================================== */

.product-controls {
max-width: 850px;
margin: 30px auto 35px;
padding: 20px;
background: #fff8fc;
border: 1px solid #f4dce9;
border-radius: 22px;
box-shadow: 0 8px 25px rgba(190,130,165,.08);
}

.search-box {
display: flex;
gap: 10px;
margin-bottom: 18px;
}

.search-box input {
flex: 1;
min-width: 0;
padding: 14px 18px;
border: 1px solid #efd5e3;
border-radius: 14px;
outline: none;
font-family: inherit;
font-size: 14px;
}

.search-box input:focus,
.filter-group select:focus {
border-color: #d987ae;
box-shadow: 0 0 0 3px rgba(217,135,174,.12);
}

.search-box button {
padding: 12px 20px;
border: none;
border-radius: 14px;
background: #d987ae;
color: white;
font-weight: bold;
cursor: pointer;
}

.filter-group {
display: flex;
flex-wrap: wrap;
gap: 12px;
align-items: center;
}

.filter-group select {
flex: 1;
min-width: 140px;
padding: 12px;
border: 1px solid #efd5e3;
border-radius: 12px;
background: white;
color: #80536c;
font-family: inherit;
outline: none;
cursor: pointer;
}

.reset-filter {
color: #c8759b;
text-decoration: none;
font-size: 13px;
font-weight: bold;
}

.reset-filter:hover {
color: #985275;
}

.product-result {
text-align: center;
color: #a58c9b;
font-size: 13px;
margin-bottom: 20px;
}

@media (max-width: 600px) {
.product-controls {
margin: 20px 12px;
padding: 15px;
}

.search-box {  
    flex-direction: column;  
}  

.search-box button {  
    width: 100%;  
}  

.filter-group {  
    flex-direction: column;  
    align-items: stretch;  
}  

.filter-group select {  
    width: 100%;  
}

}

</style>
</head>

<body>

<!-- =====================================
     HEADER
===================================== -->

<header class="header">

    <a href="index.php" class="logo">

        <img
            src="assets/logo vs.jpeg"
            alt="Veloura Skin Logo"
        >

        <span>
            VELOURA
            <small>SKIN</small>
        </span>

    </a>

    <nav class="navigation">

        <a href="#home">Home</a>
        <a href="#produk">Products</a>
        <a href="#about">About Us</a>

    </nav>

    <a href="cart.php" class="cart-button">
        🛒 Keranjang
    </a>

</header>

<main>

<!-- =====================================
     HERO SECTION
===================================== -->

<section class="hero" id="home">

    <div class="hero-content">

        <span class="eyebrow">
            ✿ WELCOME TO VELOURA SKIN ✿
        </span>

        <h1>
            Your Beauty,<br>
            <span>Our Priority.</span>
        </h1>

        <p>
            Discover your beauty with our lovely
            skincare collection. Little care,
            lovely results!
        </p>

        <a href="#produk" class="main-button">
            Explore Products ♡
        </a>

        <div class="hero-note">
            ✧ made with love, specially for you ✧
        </div>

    </div>

    <!-- MASKOT LUVIE -->

    <div class="hero-mascot">

        <span class="mascot-decoration decoration-one">
            ✦
        </span>

        <span class="mascot-decoration decoration-two">
            ♡
        </span>

        <span class="mascot-decoration decoration-three">
            ✧
        </span>

        <div class="mascot-circle">

            <img
                src="assets/luvie.png"
                alt="Luvie Mascot"
            >

        </div>

        <span>
            Say hello to Luvie! ♡
        </span>

    </div>

</section>

<!-- =====================================
     FEATURES
===================================== -->

<section class="features">

    <div>♡ Lovely Products</div>

    <div>✿ Beauty Essentials</div>

    <div>☁ Easy Shopping</div>

</section>

<!-- =====================================
     PRODUCTS
===================================== -->

<section class="products-section" id="produk">

    <div class="section-heading">

        <span>
            ✿ OUR COLLECTION ✿
        </span>

        <h2>
            Lovely Products
        </h2>

        <p>
            Find your favorite skincare here!
        </p>

    </div>

    <!-- SEARCH & FILTER PRODUK -->

<form action="index.php" method="GET" class="product-controls">

    <div class="search-box">

        <input
            type="text"
            name="search"
            placeholder="🔍 Cari produk favoritmu..."
            value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>"
        >

        <button type="submit">
            Cari ♡
        </button>

    </div>

    <div class="filter-group">

        <select name="category" onchange="this.form.submit()">

            <option value="">🌸 Semua Kategori</option>

            <?php foreach ($categories as $cat): ?>

                <option
                    value="<?php echo htmlspecialchars($cat, ENT_QUOTES, 'UTF-8'); ?>"
                    <?php echo ($category === $cat) ? 'selected' : ''; ?>
                >
                    <?php echo htmlspecialchars($cat); ?>
                </option>

            <?php endforeach; ?>

        </select>

        <select name="sort" onchange="this.form.submit()">

            <option value="terbaru" <?php echo $sort === 'terbaru' ? 'selected' : ''; ?>>
                ✨ Terbaru
            </option>

            <option value="termurah" <?php echo $sort === 'termurah' ? 'selected' : ''; ?>>
                💗 Harga Termurah
            </option>

            <option value="termahal" <?php echo $sort === 'termahal' ? 'selected' : ''; ?>>
                💗 Harga Termahal
            </option>

        </select>

        <a href="index.php" class="reset-filter">
            Reset Filter ↻
        </a>

    </div>

</form>

<p class="product-result">
    Menampilkan <?php echo count($products); ?> produk ♡
</p>

    <div class="product-grid">

        <?php if (count($products) > 0): ?>

            <?php foreach ($products as $product): ?>

                <article class="product-card">

                    <div class="product-image">

                        <img
                            src="assets/<?php echo htmlspecialchars(basename($product['image'])); ?>"
                            alt="<?php echo htmlspecialchars($product['name']); ?>"
                            loading="lazy"
                        >

                    </div>

                    <div class="product-info">

                        <h3>
                            <?php echo htmlspecialchars($product['name']); ?>
                        </h3>

                        <p class="description">
                            <?php echo htmlspecialchars($product['description']); ?>
                        </p>

                        <div class="product-bottom">

                            <strong class="price">
                                Rp<?php echo number_format((float)$product['price'], 0, ',', '.'); ?>
                            </strong>

                            <span class="stock">
                                Stok:
                                <?php echo (int)$product['stock']; ?>
                            </span>

                        </div>

                        <?php if ((int)$product['stock'] > 0): ?>

                            <form action="cart.php" method="POST">

                                <input
                                    type="hidden"
                                    name="product_id"
                                    value="<?php echo (int)$product['id']; ?>"
                                >

                                <input
                                    type="hidden"
                                    name="quantity"
                                    value="1"
                                >

                                <button
                                    type="submit"
                                    class="add-cart-button"
                                    name="action"
                                    value="add"
                                >
                                    + Tambah ke Keranjang
                                </button>

                            </form>

                        <?php else: ?>

                            <button
                                class="add-cart-button disabled"
                                disabled
                            >
                                Stok Habis
                            </button>

                        <?php endif; ?>

                    </div>

                </article>

            <?php endforeach; ?>

        <?php else: ?>

            <p class="empty-products">
                Belum ada produk tersedia.
                Silakan cek kembali nanti ♡
            </p>

        <?php endif; ?>

    </div>

</section>

<!-- =====================================
     ABOUT US
===================================== -->

<section class="about-section" id="about">

    <span>
        ♡ A LITTLE STORY ABOUT US ♡
    </span>

    <h2>
        Beauty Begins With Care
    </h2>

    <p>
        Veloura Skin is here to make your skincare
        shopping easier, sweeter, and more enjoyable.
        Find your lovely skincare essentials with us!
    </p>

</section>

</main>

<!-- =====================================
     FOOTER
===================================== -->

<footer class="footer">

    <h2>
        VELOURA SKIN
    </h2>

    <p>
        Your Beauty, Our Priority ♡
    </p>

    <small>
        © 2026 Veloura Skin. All rights reserved.
    </small>

</footer>

<!-- =====================================
     SCROLL ANIMATION
===================================== -->

<script>

document.addEventListener("DOMContentLoaded", function() {

    const elements = document.querySelectorAll(
        ".product-card, .features > div, .section-heading, .about-section"
    );

    if ("IntersectionObserver" in window) {

        const observer = new IntersectionObserver(
            function(entries) {

                entries.forEach(function(entry) {

                    if (entry.isIntersecting) {

                        entry.target.classList.add("show");

                        observer.unobserve(entry.target);

                    }

                });

            },
            {
                threshold: 0.12
            }
        );

        elements.forEach(function(element, index) {

            element.classList.add("reveal");

            if (element.classList.contains("product-card")) {
                element.style.transitionDelay =
                    (index % 3) * 0.12 + "s";
            }

            observer.observe(element);

        });

    } else {

        elements.forEach(function(element) {
            element.classList.add("show");
        });

    }

});

</script>
<?php include __DIR__ . "/includes/luvie-widget.php"; ?>

</body>
</html>