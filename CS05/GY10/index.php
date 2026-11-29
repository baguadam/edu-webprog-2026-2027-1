<?php

// $_GET
// $_POST

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $password = $_POST["password"] ?? "";

    if (!isset($_POST["password"])) {
        $errors["password"] = "Hiányzik!";
    } else if (!filter_var($_POST["password"], FILTER_VALIDATE_EMAIL)) {
        $errors["password"] = "Rossz a formátum";
    }

    $errors = [];

    if (!filter_var($_POST["password"], FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Valami rossz az emaillel";
    }

    $reg = '/^[0-9]{4}$/'; 
    if (!preg_match($reg, $_POST["password"])) {
        $errors["regex"] = "Regex error";
    }
}

$reg = '/^[0-9]{16}$/';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="GET">
        <input type="text" name="password" required>
        <?php if(isset($errors["email"])): ?>
            <span><?= $errors["email"] ?></span>
        <?php endif ?>

        <button type="submit">Elküldés</button>
    </form>
</body>
</html>