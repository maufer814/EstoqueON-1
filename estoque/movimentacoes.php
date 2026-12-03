<?php
require "../resources/config.php";
require "../resources/autenticacao.php";
//require "../resources/permissao.php";

$sql = "SELECT 
            EstoqueON_Movimentacao.id_estoque,
            EstoqueON_Produtos.nome,
            EstoqueON_Movimentacao.tipo,
            EstoqueON_Movimentacao.qtd,
            EstoqueON_Movimentacao.data
        FROM EstoqueON_Movimentacao
        INNER JOIN EstoqueON_Estoque 
            ON EstoqueON_Estoque.idProduto = EstoqueON_Movimentacao.id_estoque
        INNER JOIN EstoqueON_Produtos
            ON EstoqueON_Produtos.id = EstoqueON_Estoque.idProduto
        ORDER BY EstoqueON_Movimentacao.data DESC, EstoqueON_Movimentacao.id DESC
        LIMIT 10";

$stmt = $conn->prepare($sql);

if (!$stmt->execute()) {
    print_r($stmt->errorInfo());
}
?>

<!DOCTYPE html>
<html lang="pt_BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="http://localhost/EstoqueON/assets/styles/produtos/listar.css?v=1">
    <title>Estoque ON - Movimentações</title>
</head>


<body>

    <div class="conteudo">
        <h2>🔄 Últimas Movimentações</h2>
        <a href="cadastrar.php">Nova Movimentação</a>
        <a href="listar.php">Visualizar Estoque</a>
        <br><br>

        <table border="1">
            <thead>
                <th>ID Produto</th>
                <th>Nome</th>
                <th>Operação</th>
                <th>QTD</th>
                <th>Data</th>
            </thead>

            <tbody>
                <?php
                $movimentacoes = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if (count($movimentacoes) > 0) {
                    foreach ($movimentacoes as $row) {
                        if ($row["tipo"] == 0) {
                            $operacao = "Entrada";
                        } else {
                            $operacao = "Saída";
                        }

                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row["id_estoque"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["nome"]) . "</td>";
                        echo "<td>" . $operacao . "</td>";
                        echo "<td>" . htmlspecialchars($row["qtd"]) . "</td>";
                        echo "<td>" . date("d/m/Y H:i", strtotime($row["data"])) . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>Nenhuma movimentação encontrada.</td></tr>";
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