<?php
require "../resources/config.php";
require "../resources/autenticacao.php";
//require "../resources/permissao.php";

$erro = "";
$sucesso = "";

$nome = "";
$descricao = "";
$categoria = "";
$valorUnitario = "";
$qtdMinima = "";
$qtdAtual = "";
$foto = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST["nome"]);
    $descricao = trim($_POST["descricao"]);
    $categoria = trim($_POST["categoria"]);
    $valorUnitario = trim($_POST["valorUnitario"]);
    $qtdMinima = trim($_POST["qtdMinima"]);

    //Substitui virgula por ponto nas casas decimais
    $valorUnitario = str_replace(',', '.', $valorUnitario);


    //VALIDAÇÃO DOS CAMPOS
    if (empty($nome)) {
        $erro .= "Nome obrigatório <br>";
    }
    if (empty($categoria)) {
        $erro .= "Selecione uma categoria <br>";
    }
    if (empty($valorUnitario) || $valorUnitario <= 0) {
        $erro .= "Preço obrigatório <br>";
    }
    if (empty($qtdMinima) || $qtdMinima <= 0) {
        $erro .= "Quantidade Mínima obrigatória <br>";
    }

    // UPLOAD DE FOTO
    if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] === UPLOAD_ERR_OK && !empty($_FILES["foto"]["name"])) {
        $extensao = strtolower(pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION));
        $foto = uniqid() . "." . $extensao;

        
        if (!move_uploaded_file($_FILES["foto"]["tmp_name"], "../uploads/produtos/" . $foto)) {
            $erro .= "Erro ao salvar a foto no servidor. <br>";
        }
    } else {
        $foto = "";   
    }

    //CADASTRO NO BD
    if ($erro == "") {
        $sql = "INSERT INTO EstoqueON_Produtos (nome, descricao, categoria, valorUnitario, qtdMinima, foto ) VALUES (:nome, :descricao, :categoria, :valorUnitario, :qtdMinima, :foto)";

        $stmt = $conn->prepare($sql);
        $stmt->bindParam(":nome", $nome);
        $stmt->bindParam(":descricao", $descricao);
        $stmt->bindParam(":categoria", $categoria);
        $stmt->bindParam(":valorUnitario", $valorUnitario);
        $stmt->bindParam(":qtdMinima", $qtdMinima);
        $stmt->bindParam(":foto", $foto);


        if ($stmt->execute()) {
            $sucesso = "Produto Cadastrado com Sucesso";

            $nome = "";
            $descricao = "";
            $categoria = "";
            $valorUnitario = "";
            $qtdMinima = "";
        } else {
            $erro = "Erro ao Cadastrar Produto ";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="http://localhost/EstoqueON/assets/styles/produtos/cadastrar.css">
    <title>EstoqueON - Cadastro de Produtos</title>
</head>

<body>
    <div class="titulo">
        <h2>Novo Produto</h2>
    </div>

    <form method="post" enctype="multipart/form-data">

        <div class="campo">
            <label for="nome">Nome do Produto</label>
            <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($nome); ?>">
        </div>

        <div class="campo">
            <label for="descricao">Descrição</label>
            <input type="text" id="descricao" name="descricao" value="<?php echo htmlspecialchars($descricao); ?>">
        </div>

        <div class="campo">
            <label for="categoria">Categoria</label>
            <select id="categoria" name="categoria">
                <option value="">Selecione uma categoria</option>
                <option value="Mercearia">Mercearia</option>
                <option value="Frios">Frios/Laticínios</option>
                <option value="Acougue">Açougue</option>
                <option value="Hortifruti">Hortifruti</option>
                <option value="Bebidas">Bebidas</option>
            </select>
        </div>

        <div class="campo">
            <label for="valorUnitario">Valor Unitário ou KG (R$)</label>
            <input type="text" id="valorUnitario" name="valorUnitario" value="<?php echo htmlspecialchars($valorUnitario); ?>">
        </div>

        <div class="campo">
            <label for="qtdMinima">Quantidade Mínima</label>
            <input type="number" id="qtdMinima" name="qtdMinima" value="<?php echo htmlspecialchars($qtdMinima); ?>">
        </div>

        <div class="campo">
             <label for="foto">Foto</label>
             <input type="file" name="foto" id="foto" accept="image/*" value="<?php echo htmlspecialchars($foto); ?>">
        </div>

        <button type="submit" id="btnCad">Cadastrar</button>

    </form>

    <a href="listar.php">Ver produtos cadastrados <br></a>

    <?php
    if ($erro != "") {
        echo "<div style='color: red;'>$erro</div>";
    } else if ($sucesso != "") {
        echo "<div style='color: green;'>$sucesso</div>";
    }
    ?>


    <script>
        document.body.addEventListener('click', function(e) {
            // Se o clique for dentro da altura de 72px da faixa do topo
            if (e.clientY <= 72) {
                window.location.href = "http://localhost/EstoqueON/produtos/listar.php"; // Altere para a URL desejada
            }
        });
    </script>

</body>

</html>