<?php
require_once __DIR__ . "/../db.class.php";

use Webprogramming\Db;

$db = new Db("sqlite:" . __DIR__ . "/../festival.sqlite");

session_start();

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $username = $_POST["username"] ?? "";
  $password = $_POST["password"] ?? "";

  $user = $db->query("SELECT * FROM users WHERE username=:username", ["username" => $username])[0] ?? null;
  if ($user && password_verify($password, $user["password_hash"])) {
    $_SESSION["user"] = $user;

    header("Location: index.php");
    exit();
  }
  $error = "Hibás felhaszálónév vagy jelszó!";
}

?>
<!doctype html>
<html lang="hu">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Belépés - Kipufogófürdői garázsfesztivál</title>
    <link rel="stylesheet" href="index.css" />
  </head>
  <body>
    <main>
      <h1>Kipufogófürdői garázsfesztivál</h1>
      <h2>Belépés</h2>

      <?php if ($error !== ""): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
      <?php endif; ?>

      <form method="post">
        <label for="username">Felhasználónév</label>
        <input id="username" name="username" autocomplete="username" />
        <label for="password">Jelszó</label>
        <input type="password" id="password" name="password" autocomplete="current-password" />
        <button type="submit">Belépés</button>
      </form>

    </main>
  </body>
</html>
