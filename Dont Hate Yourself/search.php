<?php
require "db.php";

$tag = $_GET["tag"];

$stmt = $pdo->prepare(
    "SELECT * FROM users WHERE JSON_CONTAINS(tags, ?)"
);
$stmt->execute([json_encode($tag)]);

echo json_encode($stmt->fetchAll());
