<?php
require_once 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $conf_email = $_POST['conf_email'];
    $cpf = $_POST['cpf'];
    $tel = $_POST['telefone'];
    $senha = $_POST['senha'];
    $conf_senha = $_POST['conf_senha'];

    // Validações
    if ($email !== $conf_email) {
        $erro = "Os e-mails não coincidem!";
    } elseif ($senha !== $conf_senha) {
        $erro = "As senhas não coincidem!";
    } else {
        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, cpf, telefone, senha) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nome, $email, $cpf, $tel, $senha_hash]);
        header("Location: login.php?sucesso=1");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
    <title>Cadastro | Colector Store</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="form-container"> <h2>Criar Conta</h2>
        <?php if(isset($erro)) echo "<p style='color:red; text-align:center;'>$erro</p>"; ?>
        
        <form method="POST">
            <input type="text" name="nome" placeholder="Nome Completo" required>
            <input type="email" name="email" placeholder="Seu E-mail" required>
            <input type="email" name="conf_email" placeholder="Confirme seu E-mail" required>
            <input type="text" name="cpf" placeholder="CPF (000.000.000-00)" required>
            <input type="text" name="telefone" placeholder="Telefone" required>
            <input type="password" name="senha" placeholder="Senha" required>
            <input type="password" name="conf_senha" placeholder="Confirme sua Senha" required>
            <button type="submit">CADASTRAR</button>
        </form>
    </div>
    <?php include 'includes/footer.php'; ?>
</body>
</html>