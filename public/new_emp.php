
<?php
session_start();

if (!isset($_SESSION["user"]) || $_SESSION["user"]["tipo"] !== "admin") {
    header("Location: index.php");
    exit();
}

$arquivo = __DIR__ . "./../storage/users.json";
$mensagem = "";

$dados = file_get_contents($arquivo);
$users = json_decode($dados, true);

if (!is_array($users)) {
    $users = [];
    $mensagem = "Não foi possível carregar os usuários.";
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && $mensagem === "") {
    $nome_emp = trim($_POST["nome_emp"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $senha = $_POST["senha"] ?? "";
    $corredor = $_POST["corredor"] ?? "";

    $corredores = [
        "Empacotados",
        "Enlatados",
        "Bebidas",
        "Higiene e limpeza",
        "Hortifrúti"
    ];

    if ($nome_emp === "" || $email === "" || $senha === "" || $corredor === "") {
        $mensagem = "Por favor, preencha todos os campos.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensagem = "Informe um e-mail válido.";
    } elseif (!in_array($corredor, $corredores, true)) {
        $mensagem = "Selecione um corredor válido.";
    } else {
        $email_existe = false;
        $corredor_ocupado = false;

        foreach ($users as $user) {
            if (strtolower($user["email"]) === strtolower($email)) {
                $email_existe = true;
            }

            if (
                $user["tipo"] === "repositor" &&
                $user["corredor"] === $corredor
            ) {
                $corredor_ocupado = true;
            }
        }

        if ($email_existe) {
            $mensagem = "Este e-mail já está cadastrado.";
        } elseif ($corredor_ocupado) {
            $mensagem = "Já existe um repositor responsável por esse corredor.";
        } else {
            $ids = array_column($users, "id");
            $id = empty($ids) ? 1 : max($ids) + 1;

            $novo_user = [
                "id" => $id,
                "nome_emp" => $nome_emp,
                "email" => $email,
                "senha" => password_hash($senha, PASSWORD_DEFAULT),
                "senha_padrao" => true,
                "tipo" => "repositor",
                "corredor" => $corredor
            ];

            $users[] = $novo_user;

            $json = json_encode(
                $users,
                JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
            );

            if (file_put_contents($arquivo, $json, LOCK_EX) !== false) {
                $mensagem = "Repositor cadastrado com sucesso!";
            } else {
                $mensagem = "Erro ao salvar o usuário.";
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
    <title>SCVM - Cadastro de Repositores</title>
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
            <h2>Gerenciamento de repositores</h2>
            <p>Cadastre novos funcionários e consulte os repositores registrados no sistema.</p>
        </section>
        <?php if ($mensagem !== ""): ?>
            <p><?= htmlspecialchars($mensagem) ?></p>
        <?php endif; ?>
        <section>
            <h2>Cadastrar novo repositor</h2>

            <form action="" method="POST">
                <div>
                    <label for="nome_emp">Nome completo</label>
                    <input type="text" id="nome_emp" name="nome_emp" required>
                </div>

                <div>
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div>
                    <label for="senha">Senha</label>
                    <input type="password" id="senha" name="senha" required>
                </div>

                <div>
                    <label for="corredor">Corredor responsável</label>
                    <select id="corredor" name="corredor" required>
                        <option value="">Selecione o corredor</option>
                        <option value="Empacotados">Empacotados</option>
                        <option value="Enlatados">Enlatados</option>
                        <option value="Bebidas">Bebidas</option>
                        <option value="Higiene e limpeza">Higiene e limpeza</option>
                        <option value="Hortifrúti">Hortifrúti</option>
                    </select>
                </div>

                <button type="submit" name="cadastrar">Cadastrar repositor</button>
            </form>
        </section>

        <section>
            <h2>Repositores cadastrados</h2>

            <table>
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Corredor responsável</th>
                        <th>Tipo de usuário</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($users as $user): ?>
                        <?php if (($user["tipo"] ?? "") === "repositor"): ?>
                        <tr>
                            <td><?= htmlspecialchars($user["nome_emp"]) ?></td>
                            <td><?= htmlspecialchars($user["email"]) ?></td>
                            <td><?= htmlspecialchars($user["corredor"]) ?></td>
                            <td><?= htmlspecialchars($user["tipo"]) ?></td>
                        </tr>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </main>

    <footer>
        <p>SCVM - Sistema de Controle de Validade de Mercadorias</p>
    </footer>

</body>
</html>
