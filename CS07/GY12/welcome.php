<?php
session_start();

if (isset($_SESSION["name"])) {
    echo "Üdv, " . $_SESSION["name"] ?? "Senki";
}
?>