<?php
session_start();

if (
    $_POST["usuario"] === $_SESSION["usuario"] &&
    $_POST["senha"] === $_SESSION["senha"]
) {
    $_SESSION["logado"] = true;
    header("Location: ../pages/painel.php");
} else {
    echo "Login inválido";
}

