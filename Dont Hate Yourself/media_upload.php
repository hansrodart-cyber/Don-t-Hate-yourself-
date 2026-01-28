<?php
session_start();
require "db.php";

if (!isset($_FILES["media"])) {
    http_response_code(400);
    exit;
}

$file = $_FILES["media"];

$allowedTypes = [
    "image/jpeg",
    "image/png",
    "image/webp",
    "audio/mpeg",
    "audio/ogg"
];

if (!in_array($file["type"], $allowedTypes)) {
    http_response_code(403);
    exit;
}

if ($file["size"] > 5 * 1024 * 1024) {
    http_response_code(413);
    exit;
}

$extension = pathinfo($file["name"], PATHINFO_EXTENSION);
$newName = bin2hex(random_bytes(16)) . "." . $extension;

$uploadDir = __DIR__ . "/../uploads/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0700, true);
}

$path = $uploadDir . $newName;

move_uploaded_file($file["tmp_name"], $path);

$userId = $_SESSION["user_id"] ?? null;
$guestId = $_SESSION["guest_id"] ?? null;

$stmt = $pdo->prepare(
    "INSERT INTO media (chat_id, sender_id, guest_id, file_path, media_type, expires_at)
     VALUES (?, ?, ?, ?, ?, DATE_ADD(NOW(), INTERVAL 24 HOUR))"
);

$stmt->execute([
    1,
    $userId,
    $guestId,
    $newName,
    $file["type"]
]);

echo "ok";
