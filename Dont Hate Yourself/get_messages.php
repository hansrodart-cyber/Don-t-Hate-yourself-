<?php
require "db.php";

$stmt = $pdo->prepare(
    "SELECT content, created_at FROM messages
     WHERE expires_at > NOW()
     ORDER BY created_at ASC"
);
$stmt->execute();

echo json_encode($stmt->fetchAll());
