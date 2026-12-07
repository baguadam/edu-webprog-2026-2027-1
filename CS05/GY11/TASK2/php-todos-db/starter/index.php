<?php
require_once "db.class.php";
use Webprogramming\Db;

$db = new Db("sqlite:./todos.db");
$todos = $db->query("SELECT * FROM todos");

$errors = [];
$title = "";
$done = false;
$message = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    var_dump($_POST);

    $action = $_POST["action"] ?? "";
    $id = $_POST["id"] ?? "";

    if ($action === "update") {
        $db->execute("UPDATE todos SET done = 1 WHERE id = :id", ["id" => $id]);
    } elseif ($action === "delete") {
        $db->execute("DELETE FROM todos WHERE id=:id", ["id" => $id]);
    }

    $title = trim($_POST["title"] ?? "");
    $done = isset($_POST["done"]);

    if ($title === "") {
        $errors["title"] = "Write a title.";
    } elseif (strlen($title) > 30) {
        $errors["title"] = "At most 30 characters.";
    }

    if (count($errors) === 0) {
        try {
            $succ = $db->execute("INSERT INTO todos (title, done, priority) VALUES (:title, :done, :priority)",
                                ["title" => $title, "done" => $done ? 1 : 0, "priority" => 2]);

            if ($succ) {
                $message = "Created element with ID " . $db->getLastInsertedId();
            }
            $title = "";
            $done = false;
        } catch (PDOException $pdo) {
            $errors["dberror"] = "Something went wrong";
        }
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
                <input hidden type="text" name="id" value="<?= $todo["id"] ?>">
                <?php if(!$todo["done"]): ?>
                    <button name="action" value="update">Done</button>
                <?php endif ?>
                <button name="action" value="delete">Delete</button>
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
        <button name="action" value="create">Add</button>
    </form>

    <?php if ($message): ?>
        <span><?= $message ?></span>
    <?php endif ?>
</body>
</html>
