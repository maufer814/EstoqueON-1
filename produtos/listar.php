<?php
require "../resources/config.php";
require "../resources/autenticacao.php";
//require "../resources/permissao.php";

$nome = $_GET["nome"] ?? "";
$descricao = $_GET["descricao"] ?? "";
$categoria = $_GET["categoria"] ?? "";
$qtdMinima = $_GET["qtdMinima"] ?? "";
$valorUnitario = $_GET["valorUnitario"] ?? "";

//Consulta base com filtro fixo
$sql = "SELECT * FROM EstoqueON_Produtos WHERE ativo = 1";
$condicoes = [];
$parametros = [];

if ($nome !== "") {
    $condicoes[] = "nome LIKE :nome";
    $parametros[":nome"] = "%$nome%";
}

if ($descricao !== "") {
    $condicoes[] = "descricao LIKE :descricao";
    $parametros[":descricao"] = "%$descricao%";
}

if ($categoria !== "") {
    $condicoes[] = "categoria = :categoria";
    $parametros[":categoria"] = $categoria;
}

if ($qtdMinima !== "") {
    $condicoes[] = "qtdMinima = :qtdMinima";
    $parametros[":qtdMinima"] = $qtdMinima;
}

if ($valorUnitario !== "") {
    $valorTratado = str_replace(',', '.', trim($valorUnitario));

    $condicoes[] = "CAST(valorUnitario AS CHAR) LIKE :valorUnitario";
    $parametros[":valorUnitario"] = "%" . $valorTratado . "%";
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
    <title>Estoque ON - Produtos Cadastrados</title>
</head>

<body>

    <div class="conteudo">
        <h2>📝 Produtos Cadastrados</h2>
        <a href="cadastrar.php">Novo Produto</a>
        <br><br>

        <form method="get" class="form-filtro">
            <div class="campos-filtro">
                <input type="text" name="nome" placeholder="Nome do produto" value="<?= htmlspecialchars($nome) ?>">
                <input type="text" name="descricao" placeholder="Descrição" value="<?= htmlspecialchars($descricao) ?>">

                <select name="categoria">
                    <option value="">Todas as Categorias</option>
                    <option value="Mercearia" <?= $categoria == 'Mercearia' ? 'selected' : '' ?>>Mercearia</option>
                    <option value="Frios" <?= $categoria == 'Frios' ? 'selected' : '' ?>>Frios/Laticínios</option>
                    <option value="Acougue" <?= $categoria == 'Acougue' ? 'selected' : '' ?>>Açougue</option>
                    <option value="Hortifruti" <?= $categoria == 'Hortifruti' ? 'selected' : '' ?>>Hortifruti</option>
                    <option value="Bebidas" <?= $categoria == 'Bebidas' ? 'selected' : '' ?>>Bebidas</option>
                </select>

                <input type="number" name="qtdMinima" placeholder="QTD Mínima" value="<?= htmlspecialchars($qtdMinima) ?>">
                <input type="text" name="valorUnitario" placeholder="Valor Unit. (R$)" value="<?= htmlspecialchars($valorUnitario) ?>">
            </div>

            <div class="acoes-filtro">
                <button type="submit">🔍 Filtrar</button>

                <?php if ($nome !== "" || $descricao !== "" || $categoria !== "" || $qtdMinima !== "" || $valorUnitario !== ""): ?>
                    <a href="?" class="btn-limpar">❌ Limpar</a>
                <?php endif; ?>
            </div>
        </form>

        <table border="1">
            <thead>
                <th>Foto</th>
                <th>Nome</th>
                <th>Descrição</th>
                <th>Categoria</th>
                <th>Valor Unitário (R$)</th>
                <th>QTD Mínima</th>
                <th>Ações</th>
            </thead>

            <tbody>
                <?php
                $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if (count($produtos) > 0) {
                    foreach ($produtos as $row) {
                        echo "<tr>";

                        //Exibe a foto do produto
                        echo "<td>";

                        if (!empty($row["foto"]) && file_exists("../uploads/produtos/" . $row["foto"])) {
                            echo "<img 
                            src='../uploads/produtos/" . htmlspecialchars($row["foto"]) . "' 
                            alt='Foto do produto' 
                            height='65px' 
                            width='65px' 
                            class='foto-produto'
                            onclick='abrirModal(this.src, \"" . htmlspecialchars(addslashes($row["nome"]), ENT_QUOTES) . "\")'
                        >";
                        } else {
                            echo "<span>Sem foto</span>";
                        }

                        echo "</td>";

                        echo "<td>" . htmlspecialchars($row["nome"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["descricao"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["categoria"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["valorUnitario"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["qtdMinima"]) . "</td>";

                        echo "<td><a title='Editar' href='editar.php?id=" . $row["id"] . "'>✏️</a> <a title='Excluir' href='excluir.php?id=" . $row["id"] . "' onclick='return confirm(\"Tem certeza que deseja excluir este produto?\")'>🗑️</a></td>";

                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='7'>Nenhum produto encontrado.</td></tr>";
                }
                ?>
            </tbody>
        </table>

    </div>

    <div id="modalFoto" class="modal-foto">
        <div class="modal-conteudo">
            <span class="fechar-modal" onclick="fecharModal()">&times;</span>
            <h3 id="nomeProduto"></h3>
            <img id="imagemExpandida" src="" alt="Foto expandida do produto">
        </div>
    </div>

    
    <script>
        document.body.addEventListener('click', function(e) {
            if (e.clientY <= 72) {
                window.location.href = "http://localhost/EstoqueON/home.php";
            }
        });

        function abrirModal(imagem, nome) {
            document.getElementById("modalFoto").style.display = "flex";
            document.getElementById("imagemExpandida").src = imagem;
            document.getElementById("nomeProduto").textContent = nome;
        }

        function fecharModal() {
            document.getElementById("modalFoto").style.display = "none";
        }

        document.getElementById("modalFoto").addEventListener("click", function(e) {
            if (e.target === this) {
                fecharModal();
            }
        });

        document.addEventListener("keydown", function(e) {
            if (e.key === "Escape") {
                fecharModal();
            }
        });
    </script>

    
</body>

</html>