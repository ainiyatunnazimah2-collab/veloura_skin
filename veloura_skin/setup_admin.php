<?php
require_once "config.php";

$stmt = $pdo->query("SELECT COUNT(*) FROM admin_users");
$adminExists = (int) $stmt->fetchColumn() > 0;

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && !$adminExists) {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || strlen($username) > 50) {
        $message = "Username wajib diisi dan maksimal 50 karakter.";
    } elseif (strlen($password) < 10) {
        $message = "Password minimal 10 karakter.";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare(
            "INSERT INTO admin_users (username, password_hash) VALUES (?, ?)"
        );
        $stmt->execute([$username, $hash]);

        $adminExists = true;
        $message = "Akun admin berhasil dibuat!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buat Admin Veloura Skin</title>
</head>
<body>
    <h2>Buat Akun Admin Veloura Skin</h2>

    <p><?= htmlspecialchars($message) ?></p>

    <?php if (!$adminExists): ?>
        <form method="POST">
            <p>Username:</p>
            <input type="text" name="username" maxlength="50" required>

            <p>Password (minimal 10 karakter):</p>
            <input type="password" name="password" minlength="10" required>

            <br><br>
            <button type="submit">Buat Akun Admin</button>
        </form>
    <?php else: ?>
        <p>Akun admin sudah tersedia.</p>
    <?php endif; ?>
</body>
</html>