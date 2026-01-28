<?php
require "db.php";

$stmt = $pdo->prepare(
    "SELECT file_path, media_type FROM media
     WHERE expires_at > NOW()
     ORDER BY created_at ASC"
);
$stmt->execute();

echo json_encode($stmt->fetchAll());
