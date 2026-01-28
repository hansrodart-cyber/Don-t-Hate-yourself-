<?php
require "db.php";

$username = trim($_POST["username"]);
$password = password_hash($_POST["password"], PASSWORD_DEFAULT);

$stmt = $pdo->prepare(
    "INSERT INTO users (username, password_hash, created_at)
     VALUES (?, ?, NOW())"
);
$stmt->execute([$username, $password]);

echo "ok";
