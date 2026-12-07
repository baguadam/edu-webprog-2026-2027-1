<?php
require_once __DIR__ . "/db.class.php";

use Webprogramming\Db;

$db = new Db("sqlite:" . __DIR__ . "/festival.sqlite");
$db->execute("PRAGMA foreign_keys = ON");
$connection = $db->getConnection();
$connection->beginTransaction();

$db->execute("DROP TABLE IF EXISTS performances");
$db->execute("DROP TABLE IF EXISTS users");
$db->execute("CREATE TABLE users (
  id INTEGER PRIMARY KEY,
  username TEXT NOT NULL UNIQUE,
  display_name TEXT NOT NULL,
  password_hash TEXT NOT NULL,
  role TEXT NOT NULL CHECK (role IN ('admin', 'member'))
)");
$db->execute('CREATE TABLE performances (
  id INTEGER PRIMARY KEY,
  user_id INTEGER NOT NULL REFERENCES users(id),
  band TEXT NOT NULL,
  title TEXT NOT NULL,
  description TEXT NOT NULL,
  approved INTEGER NOT NULL DEFAULT 0 CHECK (approved IN (0, 1))
)');

$users = [
  [1, "sally", "Sally", "garazs", "admin"],
  [2, "villam", "Villám McQueen", "padlogaz", "member"],
  [3, "matuka", "Matuka", "vontatas", "member"],
];
foreach ($users as [$id, $username, $name, $password, $role]) {
  $db->execute(
    "INSERT INTO users (id, username, display_name, password_hash, role) VALUES (?, ?, ?, ?, ?)",
    [$id, $username, $name, password_hash($password, PASSWORD_DEFAULT), $role]
  );
}

$performances = [
  [2, "Quimby", "Kézifékes nagyszínpad", "Villám a beállás végén egy körrel ünnepelne. A hangmérnök kérte, hogy az a kör a Szondi utcán kívül legyen.", 0],
  [3, "30Y", "Tréleres hangpróba", "Matuka elhozta a hangfalakat. A trélerre ragasztott cetli szerint a dobosért még vissza kell menni.", 0],
  [1, "Elefánt", "Koncert két parkolóhelyen", "Sally felfestette a színpad határát. A basszusgitáros a kettes helyre álljon.", 1],
  [2, "Kiscsillag", "Ráadás a garázsban", "A garázskapu a refrénnél nyílik. A távirányító ezúttal Villámnál van.", 0],
];
foreach ($performances as $performance) {
  $db->execute("INSERT INTO performances (user_id, band, title, description, approved) VALUES (?, ?, ?, ?, ?)", $performance);
}
$connection->commit();

echo "Elkészült az adatbázis.\n";
