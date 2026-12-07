<?php
session_start();

$name = $_GET["name"] ?? "Senki";
$_SESSION["name"] = $name;
header("Location: welcome.php");
?>