<?php
    if($_SESSION["perfil"] != "ADM")
    {
        die("🔴 Acesso negado. Você não tem permissão para essa funcionalidade");
    }

?>