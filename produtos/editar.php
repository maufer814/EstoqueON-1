
<?php
require "../resources/config.php";
require "../resources/autenticacao.php";
//require "../resources/permissao.php";

//Recebe o ID enviado pela URL
$id = $_GET["id"] ?? '';

//Retorna à página de listagem caso não possua ID
if (empty($id)) {
    header("Location: listar.php");
    exit;
}

//Busca o produto pelo ID recebido
$rProduto = "SELECT * FROM EstoqueON_Produtos WHERE id = :id";
$stmt = $conn->prepare($rProduto);
$stmt->bindParam(":id", $id);
$stmt->execute();

//Transforma o registro do produto em array associativo
$produto = $stmt->fetch(PDO::FETCH_ASSOC);

//Verifica se o produto existe
if (!$produto) {
    header("Location: listar.php");
    exit;
}

//Atualização dos dados
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST["nome"];
    $descricao = $_POST["descricao"];
    $categoria = $_POST["categoria"];
    $valorUnitario = str_replace(",", ".", $_POST["valorUnitario"]);
    $qtdMinima = $_POST["qtdMinima"];

    $fotoAtual = $produto["foto"];
    $foto = $fotoAtual;

    //Verifica se uma nova foto foi enviada
    if ($_FILES["foto"]["error"] != UPLOAD_ERR_NO_FILE) {

        if ($_FILES["foto"]["error"] == UPLOAD_ERR_OK) {

            //Identifica o tipo real do arquivo
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $tipoArquivo = finfo_file($finfo, $_FILES["foto"]["tmp_name"]);
            finfo_close($finfo);

            $tiposPermitidos = [
                "image/jpeg" => "jpg",
                "image/png" => "png",
                "image/webp" => "webp"
            ];

            //Verifica se o formato é permitido
            if (isset($tiposPermitidos[$tipoArquivo])) {

                $novaFoto = uniqid() . "." . $tiposPermitidos[$tipoArquivo];

                $caminhoFoto = "../uploads/produtos/" . $novaFoto;

                //Move a nova foto para a pasta de uploads
                if (move_uploaded_file($_FILES["foto"]["tmp_name"], $caminhoFoto)) {
                    $foto = $novaFoto;
                } else {
                    die("Erro ao enviar a nova foto.");
                }

            } else {
                die("Formato de imagem inválido. Utilize JPG, PNG ou WEBP.");
            }

        } else {
            die("Ocorreu um erro durante o envio da foto.");
        }
    }

    //Atualiza os dados do produto
    $sql = "UPDATE EstoqueON_Produtos SET 
            nome = :nome,
            descricao = :descricao,
            categoria = :categoria,
            valorUnitario = :valorUnitario,
            qtdMinima = :qtdMinima,
            foto = :foto
            WHERE id = :id";

    $stmt = $conn->prepare($sql);

    $stmt->bindParam(":id", $id);
    $stmt->bindParam(":nome", $nome);
    $stmt->bindParam(":descricao", $descricao);
    $stmt->bindParam(":categoria", $categoria);
    $stmt->bindParam(":valorUnitario", $valorUnitario);
    $stmt->bindParam(":qtdMinima", $qtdMinima);
    $stmt->bindParam(":foto", $foto);

    try {
        $stmt->execute();

        //Exclui a foto antiga somente após atualizar o banco
        if ($foto != $fotoAtual && !empty($fotoAtual)) {

            $caminhoAntigo = "../uploads/produtos/" . $fotoAtual;

            if (file_exists($caminhoAntigo)) {
                unlink($caminhoAntigo);
            }
        }

        header("Location: listar.php");
        exit;

    } catch (PDOException $e) {

        //Remove a nova foto caso a atualização falhe
        if ($foto != $fotoAtual && file_exists($caminhoFoto)) {
            unlink($caminhoFoto);
        }

        die("Erro ao atualizar o produto: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="http://localhost/EstoqueON/assets/styles/produtos/editar.css">

    <title>EstoqueON - Editar Produto</title>
</head>

<body>

    <main class="container">

        <h2>📝 Editar Produto</h2>

        <form method="post" enctype="multipart/form-data">

            <label for="nome">Nome:</label>
            <input type="text" name="nome" id="nome" value="<?= htmlspecialchars($produto['nome'] ?? '') ?>" required>

            <label for="descricao">Descrição:</label>
            <input type="text" name="descricao" id="descricao" value="<?= htmlspecialchars($produto['descricao'] ?? '') ?>">

            <label for="categoria">Categoria:</label>

            <select name="categoria" id="categoria" required>

                <option value="">Selecione uma categoria</option>

                <option value="Mercearia" <?= $produto['categoria'] == 'Mercearia' ? 'selected' : '' ?>>
                    Mercearia
                </option>

                <option value="Frios" <?= $produto['categoria'] == 'Frios' ? 'selected' : '' ?>>
                    Frios/Laticínios
                </option>

                <option value="Acougue" <?= $produto['categoria'] == 'Acougue' ? 'selected' : '' ?>>
                    Açougue
                </option>

                <option value="Hortifruti" <?= $produto['categoria'] == 'Hortifruti' ? 'selected' : '' ?>>
                    Hortifruti
                </option>

                <option value="Bebidas" <?= $produto['categoria'] == 'Bebidas' ? 'selected' : '' ?>>
                    Bebidas
                </option>

            </select>

            <label for="valorUnitario">Valor Unitário ou KG (R$):</label>
            <input type="text" name="valorUnitario" id="valorUnitario" value="<?= htmlspecialchars($produto['valorUnitario'] ?? '') ?>" required>

            <label for="qtdMinima">Quantidade Mínima:</label>
            <input type="number" name="qtdMinima" id="qtdMinima" min="0" value="<?= htmlspecialchars($produto['qtdMinima'] ?? '') ?>" required>

            <label>Foto Atual:</label>

            <div class="foto-atual">

                <?php
                if (!empty($produto["foto"]) && file_exists("../uploads/produtos/" . $produto["foto"])) {
                    echo "<img src='../uploads/produtos/" . htmlspecialchars($produto["foto"]) . "' title='" . htmlspecialchars($produto["nome"]) . "' alt='Foto do produto'>";
                } else {
                    echo "<span>Sem foto cadastrada</span>";
                }
                ?>

            </div>

            <label for="foto" class="label-foto">Nova Foto:</label>

            <div class="upload-foto">

                <input type="file" name="foto" id="foto" accept="image/jpeg, image/png, image/webp">

                <label for="foto" class="upload-area">
                    <span class="upload-icone">📁</span>

                    <span class="upload-texto">
                        <strong>Selecione uma imagem</strong>
                        <small>JPG, PNG ou WEBP</small>
                    </span>

                    <span class="upload-botao">Escolher arquivo</span>
                </label>

                <span class="upload-info">Selecione uma nova imagem somente se desejar substituir a atual.</span>

            </div>

            <button type="submit">✅ Atualizar Dados</button>

        </form>

    </main>

</body>

</html>
