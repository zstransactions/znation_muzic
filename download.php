<?php
require "config.php";

$id = (int)($_GET["id"] ?? 0);
$stmt = $conn->prepare("SELECT title, audio_file FROM songs WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$song = $stmt->get_result()->fetch_assoc();

if (!$song) die("Song not found.");

$file = __DIR__ . "/uploads/music/" . basename($song["audio_file"]);
if (!is_file($file)) die("Audio file is missing.");

$conn->query("UPDATE songs SET downloads = downloads + 1 WHERE id = " . $id);

header("Content-Type: application/octet-stream");
header("Content-Disposition: attachment; filename=\"" . basename($song["title"]) . ".mp3\"");
header("Content-Length: " . filesize($file));
readfile($file);
exit;
?>