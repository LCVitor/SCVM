<?php
session_start();
$email_salvo = $_COOKIE["email_salvo"] ?? "";
$error = $_SESSION["error"] ?? "";
unset($_SESSION["error"]);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];  
    
    $file = __DIR__ . "/../storage/users.json";
    $data = file_get_contents($file);
    $users = json_decode($data, true);
    $control = false;
    foreach ($users as $user) {

        if (!isset($email) || !isset($password)) {
            echo "<p style='color: red;'>Por favor, preencha todos os campos.</p>";
            continue;
        }

        if ($user["email"] === $email && (password_verify($password, $user["senha"]) || $user["senha"] == $password)) {
            session_regenerate_id(true);
            $_SESSION["user"] = [
                'id' => $user['id'],
                'nome' => $user['nome'],
                'email' => $user['email'],
                'tipo' => $user['tipo'],
                "corredor" => $user["corredor"] ?? ""
            ];
            $control = true;
            echo "<p style='color: green;'>Login realizado com sucesso!</p>";
            if (isset($_POST["lembrar"])) {
                setcookie("email_salvo", $email, time() + (86400 * 30), "/");
            } else {
                setcookie("email_salvo", "", time() - 3600, "/");
            }
            if ($user["tipo"] === "admin") {
                header("Location: dashboard.php");
                exit();
            } elseif ($user["tipo"] === "repositor") {

                header("Location: app/dashboard.php");
                exit();
            }
        }
    }

    if (!$control) {
        $_SESSION['error'] = "E-mail ou senha incorretos.";
        header("Location: index.php");
        exit();
    }

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Começo</title>
</head>
<body>
    <main>
        <h1>SCVM</h1>
        <h2>Entrar</h2>

        <form action="" method="POST">
            <div>
                <label for="email">E-mail</label>
                <input type="email" name="email" id="email" value="<?= htmlspecialchars($email_salvo) ?>" required>
            </div>

            <div>
                <label for="password">Senha</label>
                <input type="password" name="password" id="password" required>
            </div>

            <label>
                <input type="checkbox" name="lembrar">
                Lembrar meu e-mail
            </label>

            <button type="submit">Entrar</button>
        </form>


        <p style="color: red;"><?= $error ?></p>
        <p>Não possui uma conta? <a href="cadastro.php">Cadastre-se</a></p>
    </main>
</body>
</html>
