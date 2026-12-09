<?php
session_start();
require_once "../config.php";

// Memastikan admin sudah login
if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

$message = "";

// Proses ketika tombol simpan ditekan
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $price = (float)($_POST["price"] ?? 0);
    $stock = (int)($_POST["stock"] ?? 0);

    if ($name === "" || $price <= 0 || $stock < 0) {
        $message = "Mohon periksa kembali data produk.";
    } elseif (
        !isset($_FILES["image"]) ||
        $_FILES["image"]["error"] !== UPLOAD_ERR_OK
    ) {
        $message = "Silakan pilih gambar produk.";
    } else {

        $file = $_FILES["image"];
        $extension = strtolower(
            pathinfo($file["name"], PATHINFO_EXTENSION)
        );

        $allowed = ["jpg", "jpeg", "png", "webp"];

        if (!in_array($extension, $allowed, true)) {
            $message = "Format gambar harus JPG, JPEG, PNG, atau WEBP.";
        } elseif ($file["size"] > 2 * 1024 * 1024) {
            $message = "Ukuran gambar maksimal 2 MB.";
        } else {

            $imageInfo = @getimagesize($file["tmp_name"]);

            if ($imageInfo === false) {
                $message = "File yang dipilih bukan gambar valid.";
            } else {

                $uploadDir = "../assets/";

                if (!is_dir($uploadDir)) {
                    $message = "Folder assets tidak ditemukan.";
                } else {

                    $image = "produk_" . bin2hex(random_bytes(8))
                        . "." . $extension;

                    $destination = $uploadDir . $image;

                    if (move_uploaded_file(
                        $file["tmp_name"],
                        $destination
                    )) {

                        try {
                            $stmt = $pdo->prepare(
                                "INSERT INTO products
                                (name, description, price, image, stock)
                                VALUES (?, ?, ?, ?, ?)"
                            );

                            $stmt->execute([
                                $name,
                                $description,
                                $price,
                                $image,
                                $stock
                            ]);

                            header("Location: produk.php?status=added");
                            exit;

                        } catch (PDOException $e) {
                            if (is_file($destination)) {
                                unlink($destination);
                            }

                            $message = "Produk gagal disimpan ke database.";
                        }

                    } else {
                        $message = "Gagal mengunggah gambar.";
                    }
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Produk | Veloura Skin</title>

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
            max-width: 650px;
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
            line-height: 1.6;
        }

        label {
            display: block;
            margin-top: 18px;
            margin-bottom: 8px;
            font-weight: bold;
            color: #765b75;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ead9e6;
            border-radius: 10px;
            font-size: 14px;
            font-family: Arial, sans-serif;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: #e78eae;
            box-shadow: 0 0 0 3px #ffeaf2;
        }

        textarea {
            resize: vertical;
        }

        .button {
            display: inline-block;
            border: none;
            background: #e78eae;
            color: white;
            padding: 12px 18px;
            text-decoration: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 22px;
        }

        .button:hover {
            background: #d66b91;
        }

        .back-button {
            background: #a9c7ed;
            margin-left: 5px;
        }

        .message {
            background: #fff0f3;
            color: #bd527a;
            padding: 12px;
            border-radius: 10px;
            margin-top: 15px;
        }

        .preview {
            margin-top: 15px;
            max-width: 150px;
            max-height: 150px;
            object-fit: contain;
            display: none;
            border-radius: 12px;
        }

        @media (max-width: 600px) {
            .container {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h2>♡ Tambah Produk Veloura Skin</h2>

    <p class="description">
        Tambahkan produk skincare baru ke katalog Veloura Skin.
    </p>

    <?php if ($message !== ""): ?>
        <div class="message">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <label>Nama Produk</label>
        <input
            type="text"
            name="name"
            placeholder="Contoh: Emina Rose PDRN"
            value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
            required
        >

        <label>Deskripsi Produk</label>
        <textarea
            name="description"
            rows="5"
            placeholder="Tuliskan deskripsi produk..."
        ><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>

        <label>Harga Produk (Rp)</label>
        <input
            type="number"
            name="price"
            min="1"
            placeholder="Contoh: 35000"
            value="<?= htmlspecialchars($_POST['price'] ?? '') ?>"
            required
        >

        <label>Stok Produk</label>
        <input
            type="number"
            name="stock"
            min="0"
            placeholder="Contoh: 20"
            value="<?= htmlspecialchars($_POST['stock'] ?? '') ?>"
            required
        >

        <label>Foto Produk</label>
        <input
            type="file"
            name="image"
            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
            id="imageInput"
            required
        >

        <img id="preview" class="preview" alt="Preview produk">

        <br>

        <button type="submit" class="button">
            + Simpan Produk
        </button>

        <a href="produk.php" class="button back-button">
            Kembali
        </a>

    </form>

</div>

<script>
document.getElementById("imageInput").addEventListener("change", function() {
    const preview = document.getElementById("preview");

    if (this.files && this.files[0]) {
        preview.src = URL.createObjectURL(this.files[0]);
        preview.style.display = "block";
    } else {
        preview.style.display = "none";
    }
});
</script>

</body>
</html>