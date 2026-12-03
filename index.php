<?php
session_start();
require "resources/config.php";

$mensagem = "";
$login = "";
$senha = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login = trim($_POST["login"]);
    $senha = $_POST["senha"];

    if ($login == "" || $senha == "") {
        $mensagem = "Preencha todos os campos corretamente!";
    } else {
        $sql = "SELECT * FROM EstoqueON_Usuarios WHERE login = :login";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(":login", $login);
        $stmt->execute();

        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && $usuario["ativo"] != 1) {

            if (password_verify($senha, $usuario["senha"])) {
                session_regenerate_id(true);

                $_SESSION["id"] = $usuario["id"];
                $_SESSION["nome"] = $usuario["nome"];
                $_SESSION["login"] = $usuario["login"];
                //$_SESSION["foto"] = $usuario["foto"];
                $_SESSION["perfil"] = $usuario["perfil"];

                header("Location: home.php");
                exit();
            } else {
                $mensagem = "Senha Inválida!";
            }
        } else {
            $mensagem = "Login Inválido ou usuário inativo!";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Entrar - EstoqueON</title>
    <link rel="stylesheet" href="index.css">
</head>

<body class="login-pagina">

    <main class="login-caixa">

        <div class="login-topo">
            <img src="assets/images/logo_text_h.png" alt="EstoqueON - Tudo sob controle">
        </div>

        <form class="login-form" method="post">
            <h1 class="login-titulo">Acesse sua conta</h1>

            <?php if ($mensagem != ""): ?>
                <p class="mensagem-login">
                    <?= htmlspecialchars($mensagem) ?>
                </p>

                <br>
            <?php endif; ?>

            <div class="campo">
                <label class="campo-rotulo">Login</label>
                <input class="campo-input" type="text" id="login" name="login" autocomplete="username">
            </div>

            <div class="campo">
                <label class="campo-rotulo" for="senha">Senha</label>
                <input class="campo-input" type="password" id="senha" name="senha" autocomplete="current-password" required>
            </div>

            <button class="botao-entrar" type="submit">Entrar</button>
        </form>

    </main>

</body>

</html>