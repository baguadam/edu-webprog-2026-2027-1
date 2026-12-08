<?php
require_once __DIR__ . "/../db.class.php";
require_once "./auth.php";

use Webprogramming\Db;

$db = new Db("sqlite:" . __DIR__ . "/../festival.sqlite");

session_start();

$user = $_SESSION["user"] ?? null;
authenticate($user);

$id = (int) $_GET["id"] ?? "";
$performance = $db->query("SELECT * FROM performances WHERE id=:id", ["id" => $id])[0] ?? null;
if ($performance === null) {
  http_response_code(404);
  exit("A fellépés nem található!");
} elseif (!authorizer($user) && (int) $performance["user_id"] !== (int) $user["id"]) {
  http_response_code(403);
  exit("Nincs jogosultságod megtekinteni!");
}

$can_manage = authorizer($user) && $performance["approved"] === 0;

if ($_SERVER["REQUEST_METHOD"] === "POST" && $can_manage) {
  $action = $_POST["action"] ?? "";
  if ($action === "delete") {
    $db->execute("DELETE FROM performances WHERE id=:id", ["id" => $id]);
    header("Location: index.php");
    exit();
  } elseif ($action === "approve") {
    $db->execute("UPDATE performances SET approved=1 WHERE id=:id", ["id" => $id]);
    header("Location: performances.php?id=" . $id);
  }
}

?>
<!doctype html>
<html lang="hu">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars($performance["title"]) ?> - Kipufogófürdői garázsfesztivál</title>
    <link rel="stylesheet" href="index.css" />
  </head>
  <body>
    <main>
      <p><a href="index.php">Vissza a fellépésekhez</a></p>
      <h1><?= htmlspecialchars($performance["title"]) ?></h1>
      <p>Zenekar: <?= htmlspecialchars($performance["band"]) ?></p>
      <p><?= htmlspecialchars($performance["description"]) ?></p>
      <p class="<?= $performance["approved"] ? "approved" : "" ?>">
        <?= $performance["approved"] ? "Jóváhagyva" : "Függőben" ?>
      </p>

      <?php if ($can_manage): ?>
        <form method="post" class="actions">
          <button type="submit" name="action" value="approve">Jóváhagy</button>
          <button type="submit" name="action" value="delete">Töröl</button>
        </form>
      <?php endif; ?>

    </main>
  </body>
</html>
