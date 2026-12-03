<?php
require "../resources/config.php";
require "../resources/autenticacao.php";
//require "../resources/permissao.php";

$nome = $_GET["nome"] ?? "";
$qtdAtual = $_GET["qtdAtual"] ?? "";

$sql = "SELECT e.idProduto, p.nome, e.qtdAtual
        FROM EstoqueON_Estoque e
        INNER JOIN EstoqueON_Produtos p ON p.id = e.idProduto
        WHERE p.ativo = 1";
$condicoes = [];
$parametros = [];

if ($nome !== "") {
    $condicoes[] = "p.nome LIKE :nome";
    $parametros[":nome"] = "%$nome%";
}
if ($qtdAtual !== "") {
    $condicoes[] = "e.qtdAtual = :qtdAtual";
    $parametros[":qtdAtual"] = $qtdAtual;
}

if (count($condicoes) > 0) {
    $sql .= " AND " . implode(" AND ", $condicoes);
}

$stmt = $conn->prepare($sql);
$stmt->execute($parametros);
?>

<!DOCTYPE html>
<html lang="pt_BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="http://localhost/EstoqueON/assets/styles/produtos/listar.css?v=1">
    <title>Estoque ON - Estoque</title>
</head>


<body>

    <div class="conteudo">
        <h2>📝 Estoque</h2>
        <a href="cadastrar.php">Nova Movimentação</a>
        
        <a href="movimentacoes.php">Visualizar Histórico</a>
        <br><br>

        <form method="get" class="form-filtro">
            <div class="campos-filtro">
                <input type="text" name="nome" placeholder="Nome do produto" value="<?= htmlspecialchars($nome) ?>">
                <input type="number" name="qtdAtual" placeholder="QTD Atual" value="<?= htmlspecialchars($qtdAtual) ?>">
            </div>

            <div class="acoes-filtro">
                <button type="submit">🔍 Filtrar</button>
                <?php if ($nome !== "" || $qtdAtual !== ""): ?>
                    <a href="?" class="btn-limpar">❌ Limpar</a>
                <?php endif; ?>
            </div>
        </form>

        <table border="1">
            <thead>
                <th>ID Produto</th>
                <th>Nome</th>
                <th>QTD Atual</th>
            </thead>

            <tbody>
                <?php
                $estoque = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if (count($estoque) > 0) {
                    foreach ($estoque as $row) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row["idProduto"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["nome"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["qtdAtual"]) . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='3'>Nenhum item encontrado no estoque.</td></tr>";
                }
                ?>
            </tbody>
        </table>

    </div>



    <script>
        document.body.addEventListener('click', function(e) {
            if (e.clientY <= 72) {
                window.location.href = "http://localhost/EstoqueON/home.php";
            }
        });
    </script>
</body>

</html>