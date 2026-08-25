<?php
require "config.php";
$q = trim($_GET["q"] ?? "");
$genre = trim($_GET["genre"] ?? "");

$sql = "SELECT * FROM songs WHERE 1=1";
$params = [];
$types = "";

if ($q !== "") {
    $sql .= " AND (title LIKE ? OR artist LIKE ? OR genre LIKE ?)";
    $like = "%$q%";
    $params = [$like, $like, $like];
    $types = "sss";
}
if ($genre !== "") {
    $sql .= " AND genre = ?";
    $params[] = $genre;
    $types .= "s";
}
$sql .= " ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$songs = $stmt->get_result();

$genres = $conn->query("SELECT DISTINCT genre FROM songs WHERE genre <> '' ORDER BY genre");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SoundWave Music</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="header">
  <a class="logo" href="index.php">🎵 Znation Muzic</a>
  <nav>
    <a href="index.php">Home</a>
    <a href="#music">Music</a>
    <a class="admin-link" href="admin/login.php">Admin</a>
  </nav>
</header>

<section class="hero">
  <div>
    <span class="tag">YOUR MUSIC • YOUR AUDIENCE</span>
    <h1>Discover music.<br><span>Share the sound.</span></h1>
    <p>Upload your music and let listeners stream and download your songs.</p>
    <a class="btn" href="#music">Explore Music</a>
  </div>
</section>

<section class="search-area">
  <form method="get">
    <input name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Search songs, artists or genres...">
    <select name="genre">
      <option value="">All genres</option>
      <?php while($g = $genres->fetch_assoc()): ?>
        <option <?= $genre === $g["genre"] ? "selected" : "" ?>><?= htmlspecialchars($g["genre"]) ?></option>
      <?php endwhile; ?>
    </select>
    <button>Search</button>
  </form>
</section>

<main id="music" class="container">
  <div class="section-heading">
    <div>
      <p class="eyebrow">MUSIC LIBRARY</p>
      <h2>Latest Releases</h2>
    </div>
    <span><?= $songs->num_rows ?> songs</span>
  </div>

  <div class="song-grid">
  <?php if ($songs->num_rows === 0): ?>
    <div class="empty">No music found yet. Add songs from the Admin area.</div>
  <?php endif; ?>

  <?php while($song = $songs->fetch_assoc()): ?>
    <article class="song-card">
      <div class="cover">
        <?php if ($song["cover_file"]): ?>
          <img src="uploads/covers/<?= htmlspecialchars($song["cover_file"]) ?>" alt="Cover">
        <?php else: ?>
          <div class="cover-placeholder">🎵</div>
        <?php endif; ?>
        <span class="genre"><?= htmlspecialchars($song["genre"]) ?></span>
      </div>
      <div class="song-info">
        <h3><?= htmlspecialchars($song["title"]) ?></h3>
        <p><?= htmlspecialchars($song["artist"]) ?></p>
        <audio controls preload="none">
          <source src="uploads/music/<?= htmlspecialchars($song["audio_file"]) ?>">
        </audio>
        <div class="song-actions">
          <a class="download" href="download.php?id=<?= $song["id"] ?>">⬇ Download</a>
          <span><?= (int)$song["downloads"] ?> downloads</span>
        </div>
      </div>
    </article>
  <?php endwhile; ?>
  </div>
</main>

<footer>
  <p>© <?= date("Y") ?> Znation Muzic. Upload and share music you have the right to distribute.</p>
</footer>
</body>
</html>