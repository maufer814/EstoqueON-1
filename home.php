<?php
require 'resources/config.php';
require 'resources/autenticacao.php';

$paginaAtiva = 'dashboard';
$nomeUsuario = $_SESSION["nome"];

// Contagem total de produtos
$totalProdutos = 0;

try {
    $stmt = $conn->query("SELECT COUNT(*) AS total FROM EstoqueON_Produtos");
    $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
    $totalProdutos = $resultado['total'];
} catch (Exception $e) {
    $totalProdutos = 0;
}


//Contagem total de itens
$totalItens = 0;

try {
    $sql = "SELECT SUM(qtdAtual) AS totalEstoque FROM EstoqueON_Estoque";

    $stmt = $conn->prepare($sql);
    $stmt->execute();

    $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
    $totalItens = (int) ($resultado["totalEstoque"] ?? 0);
} catch (Exception $e) {
    $totalItens = 0;
}


function formatarMoeda($valor)
{
    return 'R$ ' . number_format($valor, 2, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - EstoqueON</title>
    <link rel="stylesheet" href="assets/styles/style.css">
</head>

<body>

    <?php include 'assets/includes/sidebar.php'; ?>

    <main class="conteudo">

        <header class="saudacao">
            <h1>Olá, <?= htmlspecialchars($nomeUsuario) ?></h1>
            <p>Veja como está o seu estoque hoje.</p>
        </header>

        <section class="cards-resumo">
            <div class="card card-resumo">
                <div class="card-rotulo">Produtos cadastrados</div>
                <div class="card-valor"><?= $totalProdutos ?></div>
            </div>
            <div class="card card-resumo">
                <div class="card-rotulo">Itens em estoque</div>
                <div class="card-valor"><?= $totalItens ?></div>
                <div class="card-detalhe">Soma de todas as unidades</div>
            </div>
        </section>

        <h2 class="secao-titulo">Ações rápidas</h2>
        <section class="acoes-rapidas">
            <a href="http://localhost/EstoqueON/produtos/cadastrar.php" class="acao">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <circle cx="12" cy="12" r="9" />
                    <path d="M12 8v8M8 12h8" />
                </svg>
                Novo produto
            </a>
            <a href="http://localhost/EstoqueON/estoque/cadastrar.php" class="acao">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 4v12m0 0-4-4m4 4 4-4M4 20h16" />
                </svg>
                Nova Movimentação
            </a>
            <a href="http://localhost/EstoqueON/estoque/listar.php" class="acao">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round">
                    <path d="M3 9h18v11H3zM3 9l2-5h14l2 5M9 13h6" />
                </svg>
                Ver estoque
            </a>
    </main>

</body>

</html>