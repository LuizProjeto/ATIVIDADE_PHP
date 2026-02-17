<?php
session_start();
session_destroy();

header("Location: /atividade_php/index.php");
exit;
