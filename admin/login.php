<?php
session_start();
if (isset($_SESSION["admin"])) { header("Location: dashboard.php"); exit; }
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST["username"] ?? "";
    $password = $_POST["password"] ?? "";
    if ($username === "znationmuzic" && $password === "Z249210@2026") {
        $_SESSION["admin"] = true;
        header("Location: dashboard.php");
        exit;
    }
    $error = "Invalid username or password.";
}
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Login</title><link rel="stylesheet" href="../assets/style.css"></head>
<body class="admin-page">
<div class="login-box">
<h1>🎵 Admin Login</h1>
<p>Manage your music library.</p>
<?php if($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post">
<label>Username</label><input name="username" required>
<label>Password</label><input type="password" name="password" required>
<button class="btn full">Login</button>
</form>
<a href="../index.php" class="back">← Back to website</a>
</div>
</body></html>