<?php
session_start();

if (!isset($_SESSION["user"]) || $_SESSION["user"]["tipo"] !== "repositor") {
    header("Location: ../index.php");
    exit();
}

$arquivo = __DIR__ . "/../../storage/products.json";
$mensagem = "";

$dados = file_get_contents($arquivo);
$products = json_decode($dados, true);

if (!is_array($products)) {
    $products = [];
    $mensagem = "Não foi possível carregar os produtos.";
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && $mensagem === "") {
    $nome = trim($_POST["nome"] ?? "");
    $data_validade = $_POST["data_validade"] ?? "";
    $quantidade = $_POST["quantidade"] ?? "";
    $cod_interno = trim($_POST["cod_interno"] ?? "");
    $cod_barras = trim($_POST["cod_barras"] ?? "");

    if (
        $nome === "" ||
        $data_validade === "" ||
        $quantidade === "" ||
        $cod_interno === "" ||
        $cod_barras === ""
    ) {
        $mensagem = "Por favor, preencha todos os campos.";
    } elseif (!is_numeric($quantidade) || (int)$quantidade < 1) {
        $mensagem = "Informe uma quantidade válida.";
    } elseif (!DateTime::createFromFormat("Y-m-d", $data_validade)) {
        $mensagem = "Informe uma data de validade válida.";
    } else {
        $codigo_existe = false;

        foreach ($products as $product) {
            if (
                $product["cod_interno"] === $cod_interno ||
                $product["cod_barras"] === $cod_barras
            ) {
                $codigo_existe = true;
                break;
            }
        }

        if ($codigo_existe) {
            $mensagem = "Já existe um produto com esse código.";
        } else {
            $ids = array_column($products, "id");
            $id = empty($ids) ? 1 : max($ids) + 1;

            $novo_produto = [
                "id" => $id,
                "nome" => $nome,
                "data_validade" => $data_validade,
                "quantidade" => (int)$quantidade,
                "cod_interno" => $cod_interno,
                "cod_barras" => $cod_barras,
                "id_repositor" => $_SESSION["user"]["id"],
                "corredor" => $_SESSION["user"]["corredor"]
            ];

            $products[] = $novo_produto;

            $json = json_encode(
                $products,
                JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
            );

            if (file_put_contents($arquivo, $json, LOCK_EX) !== false) {
                $mensagem = "Produto cadastrado com sucesso!";
            } else {
                $mensagem = "Erro ao salvar o produto.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SCVM | Cadastrar Mercadoria</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <h1>SCVM</h1>
        <p>Sistema de Controle de Validade de Mercadorias</p>
    </header>

    <nav>
        <a href="dashboard.php">Início</a>
        <a href="products.php">Mercadorias</a>
        <a href="add_prod.php">Cadastrar mercadoria</a>
        <a href="../logout.php">Sair</a>
    </nav>

    <main>
        <section>
            <h2>Cadastrar mercadoria</h2>
            <p>Preencha os dados da mercadoria para adicioná-la ao sistema.</p>

            <?php if ($mensagem !== ""): ?>
                <p><?= htmlspecialchars($mensagem) ?></p>
            <?php endif; ?>

            <form action="" method="POST">
                <label for="nome">Nome da mercadoria</label>
                <input type="text" name="nome" id="nome" required>

                <label for="cod_interno">Código interno</label>
                <input type="text" name="cod_interno" id="cod_interno" required>

                <label for="cod_barras">Código de barras</label>
                <input type="text" name="cod_barras" id="cod_barras" required>

                <label for="data_validade">Data de validade</label>
                <input type="date" name="data_validade" id="data_validade" required>

                <label for="quantidade">Quantidade</label>
                <input type="number" name="quantidade" id="quantidade" min="1" required>

                <button type="submit" name="cadastrar">Cadastrar mercadoria</button>
            </form>
        </section>
    </main>

    <footer>
        <p>SCVM - Sistema de Controle de Validade de Mercadorias</p>
    </footer>
</body>
</html>