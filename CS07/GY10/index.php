<?php
$errors = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $hobby = $_POST["hobby"] ?? "";
    if (!filter_var($hobby, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Nem valid email"; 
    }
    $regex_string = '/^[0-9]{4}$/';
    if (!preg_match($regex_string, $hobby)) {
        $errors["regex"] = "Nem számok!";
    }
    var_dump($hobby);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST">
        <input type="text" name="hobby" value=<?= $_POST["hobby"] ?? "" ?>>
        <?php if (isset($errors["email"])): ?>
            <span><?= $errors["email"] ?></span>
        <?php endif ?>

        <button type="submit">Elküld</button>
    </form>
    
</body>
</html>