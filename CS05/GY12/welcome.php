<?php
session_start();

$name = $_SESSION["name"] ?? "Senki";
echo "Üdv, ". $name;
?>