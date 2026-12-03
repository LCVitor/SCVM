<?php
session_start();

if (
    !isset($_SESSION["user"]) ||
    $_SESSION["user"]["tipo"] !== "repositor"
) {
    header("Location: ../index.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Painel do repositor do SCVM">
    <title>SCVM | Painel do Repositor</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <h1>SCVM</h1>
        <p>Sistema de Controle de Validade de Mercadorias</p>
    </header>

    <nav>
        <a href="dashboard.php">Início</a>
        <a href="#">Mercadorias</a>
        <a href="add_prod.php">Cadastrar mercadoria</a>
        <a href="../logout.php">Sair</a>
    </nav>

    <main>
        <section>
            <h2>Painel do Repositor</h2>
            <p>Bem-vindo ao sistema de controle de validade.</p>
        </section>

        <section>
            <h2>Resumo do corredor</h2>
            <div>
                <h3>Mercadorias cadastradas</h3>
                <p>0</p>
            </div>
            <div>
                <h3>Próximas do vencimento</h3>
                <p>0</p>
            </div>
            <div>
                <h3>Mercadorias vencidas</h3>
                <p>0</p>
            </div>
        </section>

        <section>
            <h2>Acesso rápido</h2>
            <a href="#">Cadastrar mercadoria</a>
            <a href="#">Consultar mercadorias</a>
        </section>
    </main>

    <footer>
        <p>SCVM - Sistema de Controle de Validade de Mercadorias</p>
    </footer>
</body>
</html>