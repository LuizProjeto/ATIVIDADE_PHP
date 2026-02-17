<?php
$nome = $_POST["nome"];
$idade = $_POST["idade"];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
</head>
<body>

    <h1>Resultado</h1>

    <p>
        Olá, <strong><?php echo $nome; ?></strong>! <br>
        Você tem <strong><?php echo $idade; ?></strong> anos.
    </p>

    <a href="index.php">Voltar</a>

</body>
</html>
