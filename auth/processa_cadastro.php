<?php
session_start();

$_SESSION["usuario"] = $_POST["usuario"];
$_SESSION["senha"] = $_POST["senha"];

header("Location: ../pages/login.php");
exit;

