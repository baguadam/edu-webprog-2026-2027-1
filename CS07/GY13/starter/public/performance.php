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
// TODO 4: Kérd le a fellépést, és ellenőrizd a hozzáférést.
$performance = null;
if ($performance === null) {
  http_response_code(404);
  exit("A fellépés nem található.");
}

// TODO 5: Számítsd ki, megjelenhetnek-e a gombok, és kezeld a POST műveleteket.
$canManage = false;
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

      <?php if ($canManage): ?>
        <form method="post" class="actions">
          <button type="submit" name="action" value="approve">Jóváhagy</button>
          <button type="submit" name="action" value="delete">Töröl</button>
        </form>
      <?php endif; ?>

    </main>
  </body>
</html>
