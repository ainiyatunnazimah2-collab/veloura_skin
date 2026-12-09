<?php
session_start();
require_once "../config.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: dashboard.php");
    exit;
}

$orderId = (int)($_POST["order_id"] ?? 0);
$status = $_POST["status"] ?? "";

$allowedStatuses = ["Menunggu", "Diproses", "Selesai"];

if ($orderId <= 0 || !in_array($status, $allowedStatuses, true)) {
    die("Data tidak valid.");
}

$stmt = $pdo->prepare(
    "UPDATE orders SET status = ? WHERE id = ?"
);

$stmt->execute([$status, $orderId]);

header("Location: dashboard.php");
exit;
?>