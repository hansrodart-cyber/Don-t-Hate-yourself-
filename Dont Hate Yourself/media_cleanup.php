$stmt = $pdo->prepare(
    "SELECT file_path FROM media WHERE expires_at < NOW()"
);
$stmt->execute();

foreach ($stmt->fetchAll() as $row) {
    @unlink(__DIR__ . "/../uploads/" . $row["file_path"]);
}

$pdo->prepare(
    "DELETE FROM media WHERE expires_at < NOW()"
)->execute();
