<?php
require "../resources/config.php";
require "../resources/autenticacao.php";
//require "../resources/permissao.php";

$erro = "";
$sucesso = "";

$stmtProdutos = $conn->prepare("SELECT id, nome FROM EstoqueON_Produtos WHERE ativo = 1 ORDER BY nome");
$stmtProdutos->execute();
$produtos = $stmtProdutos->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $produtoEscolhido = $_POST["produto"] ?? "";
    $tipo = $_POST["tipo"] ?? "";
    $qtd = (int) ($_POST["qtd"] ?? 0);

    $partes = explode(" - ", $produtoEscolhido);
    $idProduto = (int) $partes[0];

    $stmtProduto = $conn->prepare("SELECT id FROM EstoqueON_Produtos WHERE id = :id AND ativo = 1");
    $stmtProduto->execute([":id" => $idProduto]);
    $produtoExiste = $stmtProduto->fetch(PDO::FETCH_ASSOC);

    if (!$produtoExiste) {
        $erro = "Selecione um produto da lista.";
    } elseif ($tipo !== "1" && $tipo !== "0") {
        $erro = "Selecione a operação.";
    } elseif ($qtd <= 0) {
        $erro = "Informe uma quantidade maior que zero.";
    } else {
        try {
            $conn->beginTransaction();

            $stmtProduto = $conn->prepare("SELECT id FROM EstoqueON_Produtos WHERE id = :id AND ativo = 1 FOR UPDATE");
            $stmtProduto->execute([":id" => $idProduto]);

            $stmtEstoque = $conn->prepare("SELECT qtdAtual FROM EstoqueON_Estoque WHERE idProduto = :idProduto FOR UPDATE");
            $stmtEstoque->execute([":idProduto" => $idProduto]);
            $estoque = $stmtEstoque->fetch(PDO::FETCH_ASSOC);

            $qtdAtual = $estoque ? (int) $estoque["qtdAtual"] : 0;

            if ($tipo === "1") {
                $novaQtd = $qtdAtual + $qtd;
            } else {
                $novaQtd = $qtdAtual - $qtd;
            }

            if ($novaQtd < 0) {
                $conn->rollBack();
                $erro = "Saída maior que a quantidade em estoque (QTD Atual: " . $qtdAtual . ").";
            } else {
                if ($estoque) {
                    $stmtSalvar = $conn->prepare("UPDATE EstoqueON_Estoque SET qtdAtual = :qtdAtual WHERE idProduto = :idProduto");
                } else {
                    $stmtSalvar = $conn->prepare("INSERT INTO EstoqueON_Estoque (idProduto, qtdAtual) VALUES (:idProduto, :qtdAtual)");
                }

                $stmtSalvar->execute([
                    ":idProduto" => $idProduto,
                    ":qtdAtual" => $novaQtd
                ]);

                $stmtMov = $conn->prepare("INSERT INTO EstoqueON_Movimentacao (id_estoque, tipo, qtd, data) VALUES (:idEstoque, :tipo, :qtd, NOW())");
                $stmtMov->execute([
                    ":idEstoque" => $idProduto,
                    ":tipo" => (int) $tipo,
                    ":qtd" => $qtd
                ]);

                $conn->commit();
                $sucesso = "Movimentação registrada com sucesso. QTD Atual: " . $novaQtd;
            }
        } catch (PDOException $e) {
            if ($conn->inTransaction()) {
                $conn->rollBack();
            }

            $erro = "Erro ao registrar movimentação.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt_BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="http://localhost/EstoqueON/assets/styles/produtos/listar.css?v=1">
    <title>Estoque ON - Nova Movimentação</title>
</head>


<body>

    <div class="conteudo">
        <h2>🔄 Nova Movimentação</h2>
        <a href="listar.php">Voltar</a>
        <br><br>

        <?php if ($erro !== ""): ?>
            <p style="color: red; font-weight: bold"><?= htmlspecialchars($erro) ?></p>
        <?php elseif ($sucesso !== ""): ?>
            <p style="color: green; font-weight: bold"><?= htmlspecialchars($sucesso) ?></p>
        <?php endif; ?>

        <form method="post" class="form-filtro">
            <div class="campos-filtro">
                <input type="text" name="produto" list="listaProdutos" placeholder="Pesquisar produto (ID ou nome)" autocomplete="off" required>
                <datalist id="listaProdutos">
                    <?php foreach ($produtos as $produto): ?>
                        <option value="<?= htmlspecialchars($produto["id"] . " - " . $produto["nome"]) ?>"></option>
                    <?php endforeach; ?>
                </datalist>
                <select name="tipo" required>
                    <option value="">Selecione a Operação</option>
                    <option value="1">Entrada</option>
                    <option value="0">Saída</option>
                </select>
                <input type="number" name="qtd" min="1" placeholder="Quantidade" required>
            </div>

            <div class="acoes-filtro">
                <button type="submit">✅ Registrar</button>
            </div>
        </form>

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