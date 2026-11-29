<?php
require_once "db.class.php";
use Webprogramming\Db;

$db = new Db("sqlite:./todos.db");
$todos = $db->query("SELECT * FROM todos");

// $pdo = new PDO("sqlite:./todos.db");
// $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
// $stmt = $pdo->query("SELECT * FROM todos");
// $todos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// try {
//     $stmt = $pdo->query("SELECT * FROM todos");
//     $todos = $stmt->fetchAll(PDO::FETCH_ASSOC);
// } catch (PDOException $ex) {
//     echo $ex;
// }

var_dump($todos);
$errors = [];
$title = "";
$done = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    $action = $_POST["action"] ?? "";
    $id = $_POST["id"] ?? "";

    if ($action === "done") {
        $db->execute("UPDATE todos SET done = 1 WHERE id = :id", ["id" => $id]);
    } else if ($action === "delete") {
        
    }

    $title = trim($_POST["title"] ?? "");
    $done = isset($_POST["done"]);

    if ($title === "") {
        $errors["title"] = "Write a title.";
    } elseif (strlen($title) > 30) {
        $errors["title"] = "At most 30 characters.";
    }

    if (count($errors) === 0) {
        $todos[] = ["title" => $title, "done" => $done];
        $title = "";
        $done = false;
    }
}

$doneCount = 0;
foreach ($todos as $todo) {
    if ($todo["done"]) {
        $doneCount++;
    }
}

$show = $_GET["show"] ?? "all";
$q = trim($_GET["q"] ?? "");

// $stmt = $pdo->query("SELECT * FROM todos WHERE title LIKE '%$q%'");
// $visible = $stmt->fetchAll(PDO::FETCH_ASSOC);

// $stmt = $pdo->prepare("SELECT * FROM todos WHERE title LIKE :q");
// $stmt->execute(["q" => "%$q%"]);
// $visible = $stmt->fetchAll(PDO::FETCH_ASSOC);

$visible = $db->query("SELECT * FROM todos WHERE title LIKE :q", ["q" => "%$q%"]);
$PRIOERITY_LOOKUP = [1 => "Low", 2 => "Normal", 3 => "High"];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Todos</title>
</head>
<body>
    <h1>Todos</h1>

    <p><?= $doneCount ?> of <?= count($todos) ?> done</p>

    <p>
        <a href="?show=all" <?= $show === "all" ? 'style="font-weight: bold"' : "" ?>>All</a>
        <a href="?show=open" <?= $show === "open" ? 'style="font-weight: bold"' : "" ?>>Open</a>
        <a href="?show=done" <?= $show === "done" ? 'style="font-weight: bold"' : "" ?>>Done</a>
    </p>

    <form method="get">
        <input type="hidden" name="show" value="<?= htmlspecialchars($show) ?>">
        <input name="q" value="<?= htmlspecialchars($q) ?>">
        <button>Search</button>
    </form>

    <?php if (count($visible) === 0): ?>
        <p>Nothing to do.</p>
    <?php else: ?>
        <ul>
        <?php foreach ($visible as $todo): ?>
            <?php if ($todo["done"]): ?>
                <li><s><?= htmlspecialchars($todo["title"]) ?></s> (<?= $PRIOERITY_LOOKUP[$todo["priority"]]; ?>)</li>
            <?php else: ?>
                <li><?= htmlspecialchars($todo["title"]) ?> (<?= $PRIOERITY_LOOKUP[$todo["priority"]]; ?>)</li>
            <?php endif; ?>

            <form method="POST" style="display: inline">
                <?php if(!$todo["done"]): ?>
                    <input hidden type="text" name="id" value="<?= $todo["id"] ?>">
                    <button name="action" value="done">Done</button>
                <?php endif ?>
            </form>

        <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <h2>Add a todo</h2>
    <form method="post">
        <input name="title" value="<?= htmlspecialchars($title) ?>">
        <?= $errors["title"] ?? "" ?>
        <label>
            <input type="checkbox" name="done" <?= $done ? "checked" : "" ?>>
            already done
        </label>
        <button>Add</button>
    </form>
</body>
</html>
