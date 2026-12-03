<?php
    $host = "143.106.241.4";
    $banco = "cl204177";
    $usuario = "cl204177";
    $senha = "cl*04062009";
    
    
    $conn = new PDO("mysql:host=$host;dbname=$banco", $usuario, $senha);
    $conn -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>