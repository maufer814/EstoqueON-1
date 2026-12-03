<?php
session_start();

// Usuário não fex login?
if(!isset($_SESSION["id"]))
{
    echo "⚠️ Você não está logado, faça o <a href='http://localhost/EstoqueON/index.php'> Login </a>";
    exit();
}


?>