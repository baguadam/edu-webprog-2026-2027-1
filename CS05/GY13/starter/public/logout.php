<?php
session_start();

$_SESSION = [];
session_destroy();
// unset($_SESSION["user"]);
header("Location: login.php");
exit();
