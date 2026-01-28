<?php
require "db.php";

$stmt = $pdo->prepare(
    "DELETE FROM messages WHERE expires_at < NOW()"
);
$stmt->execute();
