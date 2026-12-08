<?php
require_once __DIR__ . "/../db.class.php";
require_once "./auth.php";

use Webprogramming\Db;

$db = new Db("sqlite:" . __DIR__ . "/../festival.sqlite");

session_start();

$user = $_SESSION["user"] ?? null;
authenticate($user);

$performances = [];
if (authorizer($user)) {
  $performances = $db->query("SELECT * FROM performances");
} else {
  $performances = $db->query("SELECT * FROM performances WHERE user_id=:user_id ORDER BY id", ["user_id" => $user["id"]]);
}

?>
<!doctype html>
<html lang="hu">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Fellépések - Kipufogófürdői garázsfesztivál</title>
    <link rel="stylesheet" href="index.css" />
  </head>
  <body>
    <main>
      <h1>Kipufogófürdői garázsfesztivál</h1>
      <p>Belépve: <?= htmlspecialchars($user["display_name"]) ?> (<?= $user["role"] === "admin" ? "adminisztrátor" : "tag" ?>)</p>
      
      <form method="post" action="logout.php">
        <button type="submit">Kilépés</button>
      </form>

      <h2>Fellépések</h2>
      <?php if ($performances === []): ?>
        <p>Nincs megjeleníthető fellépés.</p>
      <?php else: ?>
        <ul>
          <?php foreach ($performances as $performance): ?>
            <li>
              <a href="performance.php?id=<?= $performance["id"] ?>"><?= htmlspecialchars($performance["title"]) ?></a>
              · <?= htmlspecialchars($performance["band"]) ?>
              · <span class="<?= $performance["approved"] ? "approved" : "" ?>">
                <?= $performance["approved"] ? "Jóváhagyva" : "Függőben" ?>
              </span>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </main>
  </body>
</html>
