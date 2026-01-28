<?php
session_start();
require "db.php";

$content = trim($_POST["content"]);
$userId = $_SESSION["user_id"] ?? null;
$guestId = $_SESSION["guest_id"] ?? null;

$stmt = $pdo->prepare(
    "INSERT INTO messages (sender_id, guest_id, content, created_at, expires_at)
     VALUES (?, ?, ?, NOW(), DATE_ADD(NOW(), INTERVAL 24 HOUR))"
);

$stmt->execute([$userId, $guestId, $content]);

echo "ok";
