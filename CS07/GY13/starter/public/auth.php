<?php 

function authenticate($user) {
    if ($user === null) {
        header('Location: login.php');
        exit();
    }
}

function authorizer($user) {
    return $user && $user["role"] === "admin";
}
