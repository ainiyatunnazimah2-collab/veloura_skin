<?php
session_start();
require_once "../config.php";

// Memastikan admin sudah login
if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

// Mengambil ID produk
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die("ID produk tidak valid.");
}

// Mengambil data produk
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    die("Produk tidak ditemukan. Periksa ID produk.");
}

$message = "";
$messageType = "error";

// Memproses perubahan produk
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $price = (int)($_POST["price"] ?? 0);
    $stock = (int)($_POST["stock"] ?? -1);

    // Gambar lama digunakan jika tidak mengganti gambar
    $image = $product["image"];

    if ($name === "" || $price <= 0 || $stock < 0) {
        $message = "Mohon periksa kembali data produk.";
    } else {

        // Memeriksa apakah admin mengunggah gambar baru
        if (
            isset($_FILES["image"]) &&
            $_FILES["image"]["error"] !== UPLOAD_ERR_NO_FILE
        ) {

            if ($_FILES["image"]["error"] !== UPLOAD_ERR_OK) {
                $message = "Gagal mengunggah gambar.";
            } elseif ($_FILES["image"]["size"] > 2 * 1024 * 1024) {
                $message = "Ukuran gambar maksimal 2 MB.";
            } else {

                $imageInfo = getimagesize($_FILES["image"]["tmp_name"]);

                $allowedTypes = [
                    "image/jpeg" => "jpg",
                    "image/png" => "png",
                    "image/webp" => "webp"
                ];

                $mime = $imageInfo["mime"] ?? "";

                if (!isset($allowedTypes[$mime])) {
                    $message = "Format gambar harus JPG, PNG, atau WEBP.";
                } else {

                    $extension = $allowedTypes[$mime];
                    $newImage = "produk_" . bin2hex(random_bytes(8)) . "." . $extension;

                    $uploadPath = __DIR__ . "/../assets/" . $newImage;

                    if (move_uploaded_file(
                        $_FILES["image"]["tmp_name"],
                        $uploadPath
                    )) {
                        $image = $newImage;
                    } else {
                        $message = "Gambar gagal disimpan.";
                    }
                }
            }
        }

        // Menyimpan perubahan ke database
        if ($message === "") {

            $stmt = $pdo->prepare("
                UPDATE products
                SET name = ?,
                    description = ?,
                    price = ?,
                    stock = ?,
                    image = ?
                WHERE id = ?
            ");

            $stmt->execute([
                $name,
                $description,
                $price,
                $stock,
                $image,
                $id
            ]);

            header("Location: produk.php?status=updated");
            exit;
        }
    }

    // Mempertahankan data yang diketik jika ada kesalahan
    $product["name"] = $name;
    $product["description"] = $description;
    $product["price"] = $price;
    $product["stock"] = $stock;
    $product["image"] = $image;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Produk | Veloura Skin</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 30px 15px;
    font-family: Arial, sans-serif;
    background: #fff4f8;
    color: #554452;
}

.container {
    max-width: 650px;
    margin: auto;
    padding: 28px;
    background: white;
    border-radius: 18px;
    box-shadow: 0 5px 20px rgba(180, 120, 150, 0.12);
}

h2 {
    color: #c36d9c;
    margin-top: 0;
}

label {
    display: block;
    margin: 15px 0 7px;
    font-weight: bold;
}

input, textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #edc9dc;
    border-radius: 9px;
    font-size: 14px;
}

textarea {
    resize: vertical;
}

.preview {
    width: 130px;
    height: 130px;
    object-fit: contain;
    display: block;
    margin: 12px 0;
    border-radius: 12px;
    background: #fff4f8;
    padding: 8px;
}

button, .back {
    display: inline-block;
    margin-top: 20px;
    padding: 12px 18px;
    border: none;
    border-radius: 9px;
    background: #d98db5;
    color: white;
    text-decoration: none;
    cursor: pointer;
    font-size: 14px;
}

.back {
    background: #91b9d5;
    margin-left: 7px;
}

.message {
    padding: 12px;
    border-radius: 9px;
    background: #ffe6eb;
    color: #a33b5b;
}
</style>
</head>

<body>

<div class="container">

<h2>✿ Edit Produk Veloura Skin</h2>

<p>Silakan ubah informasi produk di bawah ini.</p>

<?php if ($message !== ""): ?>
    <p class="message">
        <?= htmlspecialchars($message) ?>
    </p>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">

    <label>Nama Produk</label>
    <input
        type="text"
        name="name"
        value="<?= htmlspecialchars($product["name"]) ?>"
        required
    >

    <label>Deskripsi Produk</label>
    <textarea name="description" rows="5"><?= htmlspecialchars($product["description"] ?? "") ?></textarea>

    <label>Harga Produk (Rp)</label>
    <input
        type="number"
        name="price"
        min="1"
        value="<?= (int)$product["price"] ?>"
        required
    >

    <label>Stok Produk</label>
    <input
        type="number"
        name="stock"
        min="0"
        value="<?= (int)$product["stock"] ?>"
        required
    >

    <label>Gambar Saat Ini</label>

    <?php if (!empty($product["image"])): ?>
        <img
            class="preview"
            src="../assets/<?= rawurlencode(basename($product["image"])) ?>"
            alt="Gambar produk"
        >
    <?php else: ?>
        <p>Belum ada gambar.</p>
    <?php endif; ?>

    <label>Ganti Gambar (Opsional)</label>
    <input
        type="file"
        name="image"
        accept=".jpg,.jpeg,.png,.webp"
    >

    <button type="submit">Simpan Perubahan</button>

    <a href="produk.php" class="back">Kembali</a>

</form>

</div>

</body>
</html>