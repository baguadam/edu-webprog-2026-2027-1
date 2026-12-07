<?php
require_once __DIR__ . "/../db.class.php";

use Webprogramming\Db;

$db = new Db("sqlite:" . __DIR__ . "/../festival.sqlite");

session_start();

// TODO 1: Kérd le a bejelentkezett felhasználót, vagy irányíts át a belépőoldalra.
$user = null;
if ($user === null) {
  exit();
}
// TODO 3: Kérd le a szerepkörnek megfelelő fellépéseket.
$performances = [];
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
              <a href="performance.php"><?= htmlspecialchars($performance["title"]) ?></a>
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
