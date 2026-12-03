
<?php
session_start();

if (!isset($_SESSION["user"])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SCVM - Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <header>
        <h1>SCVM</h1>

        <nav>
            <a href="dashboard.php">Início</a>
            <a href="#">Mercadorias</a>
            <a href="#">Cadastrar mercadoria</a>
            <a href="new_emp.php">Cadastrar repositor</a>
            <a href="logout.php">Sair</a>
        </nav>
    </header>

    <main>
        <section>
            <h2>Dashboard</h2>
            <p>Bem-vindo ao Sistema de Controle de Validade de Mercadorias.</p>
        </section>

        <section>
            <h2>Resumo do estoque</h2>

            <article>
                <h3>Mercadorias cadastradas</h3>
                <p>0</p>
            </article>

            <article>
                <h3>Próximas do vencimento</h3>
                <p>0</p>
            </article>

            <article>
                <h3>Mercadorias vencidas</h3>
                <p>0</p>
            </article>
        </section>

        <section>
            <h2>Acesso rápido</h2>
            <a href="cadastrar_mercadoria.php">Cadastrar mercadoria</a>
            <a href="mercadorias.php">Consultar mercadorias</a>
        </section>
    </main>

    <footer>
        <p>SCVM - Sistema de Controle de Validade de Mercadorias</p>
    </footer>

</body>
</html>