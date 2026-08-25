<?php
session_start();
if (!isset($_SESSION["admin"])) { header("Location: login.php"); exit; }
require "../config.php";

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["upload"])) {
    $title = trim($_POST["title"] ?? "");
    $artist = trim($_POST["artist"] ?? "");
    $genre = trim($_POST["genre"] ?? "Other");
    $description = trim($_POST["description"] ?? "");

    $audio = $_FILES["audio"] ?? null;
    $cover = $_FILES["cover"] ?? null;

    $allowedAudio = ["mp3"=>"audio/mpeg", "wav"=>"audio/wav", "ogg"=>"audio/ogg", "m4a"=>"audio/mp4"];
    $allowedImages = ["jpg"=>"image/jpeg", "jpeg"=>"image/jpeg", "png"=>"image/png", "webp"=>"image/webp"];

    if ($title === "" || $artist === "" || !$audio || $audio["error"] !== UPLOAD_ERR_OK) {
        $error = "Title, artist and a valid audio file are required.";
    } else {
        $audioExt = strtolower(pathinfo($audio["name"], PATHINFO_EXTENSION));
        if (!isset($allowedAudio[$audioExt])) {
            $error = "Audio must be MP3, WAV, OGG or M4A.";
        } elseif ($audio["size"] > 30 * 1024 * 1024) {
            $error = "Audio file must be 30MB or smaller.";
        } else {
            $audioName = uniqid("song_", true) . "." . $audioExt;
            if (!move_uploaded_file($audio["tmp_name"], "../uploads/music/" . $audioName)) {
                $error = "Could not save audio file.";
            } else {
                $coverName = null;
                if ($cover && $cover["error"] === UPLOAD_ERR_OK) {
                    $coverExt = strtolower(pathinfo($cover["name"], PATHINFO_EXTENSION));
                    if (!isset($allowedImages[$coverExt]) || $cover["size"] > 5 * 1024 * 1024) {
                        $error = "Cover must be JPG, PNG or WEBP and 5MB or smaller.";
                        @unlink("../uploads/music/" . $audioName);
                    } else {
                        $coverName = uniqid("cover_", true) . "." . $coverExt;
                        move_uploaded_file($cover["tmp_name"], "../uploads/covers/" . $coverName);
                    }
                }
                if ($error === "") {
                    $stmt = $conn->prepare("INSERT INTO songs (title, artist, genre, description, audio_file, cover_file) VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt->bind_param("ssssss", $title, $artist, $genre, $description, $audioName, $coverName);
                    $stmt->execute();
                    $message = "Song uploaded successfully!";
                }
            }
        }
    }
}

if (isset($_GET["delete"])) {
    $id = (int)$_GET["delete"];
    $stmt = $conn->prepare("SELECT audio_file, cover_file FROM songs WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $song = $stmt->get_result()->fetch_assoc();
    if ($song) {
        @unlink("../uploads/music/" . basename($song["audio_file"]));
        if ($song["cover_file"]) @unlink("../uploads/covers/" . basename($song["cover_file"]));
        $stmt = $conn->prepare("DELETE FROM songs WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
    header("Location: dashboard.php");
    exit;
}

$songs = $conn->query("SELECT * FROM songs ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Music Admin</title><link rel="stylesheet" href="../assets/style.css"></head>
<body class="admin-page">
<header class="header"><a class="logo" href="../index.php">🎵 SoundWave</a><nav><a href="../index.php">View Site</a><a href="logout.php">Logout</a></nav></header>
<main class="admin-container">
<h1>Music Dashboard</h1>
<p class="muted">Upload and manage your music library.</p>
<?php if($message): ?><div class="success"><?= htmlspecialchars($message) ?></div><?php endif; ?>
<?php if($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<section class="upload-panel">
<h2>Upload New Song</h2>
<form method="post" enctype="multipart/form-data" class="upload-form">
<input type="hidden" name="upload" value="1">
<label>Song Title <input name="title" required></label>
<label>Artist <input name="artist" required></label>
<label>Genre <input name="genre" placeholder="Afrobeats, Gospel, Hip Hop..."></label>
<label>Description <textarea name="description" rows="4"></textarea></label>
<label>Audio File <input type="file" name="audio" accept=".mp3,.wav,.ogg,.m4a" required></label>
<label>Cover Image <input type="file" name="cover" accept=".jpg,.jpeg,.png,.webp"></label>
<button class="btn">Upload Music</button>
</form>
</section>

<section>
<h2>Your Songs</h2>
<div class="admin-table">
<?php while($song=$songs->fetch_assoc()): ?>
<div class="admin-row">
<div><strong><?= htmlspecialchars($song["title"]) ?></strong><br><span><?= htmlspecialchars($song["artist"]) ?> · <?= htmlspecialchars($song["genre"]) ?></span></div>
<div><?= (int)$song["downloads"] ?> downloads</div>
<a class="delete" onclick="return confirm('Delete this song?')" href="?delete=<?= $song["id"] ?>">Delete</a>
</div>
<?php endwhile; ?>
</div>
</section>
</main>
</body></html>