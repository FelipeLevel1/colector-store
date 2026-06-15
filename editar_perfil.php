<?php
session_start();
require_once 'includes/db.php';
if (!isset($_SESSION['usuario_id'])) { header("Location: login.php"); exit(); }

$mensagem = "";

// Processar atualização
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['btn_dados'])) {
        // Atualizar Nome, CPF e Telefone
        $stmt = $pdo->prepare("UPDATE usuarios SET nome = ?, cpf = ?, telefone = ? WHERE id = ?");
        $stmt->execute([$_POST['nome'], $_POST['cpf'], $_POST['telefone'], $_SESSION['usuario_id']]);
        $mensagem = "Dados atualizados com sucesso!";
    } elseif (isset($_POST['btn_senha'])) {
        // Verificar senha antiga
        $stmt = $pdo->prepare("SELECT senha FROM usuarios WHERE id = ?");
        $stmt->execute([$_SESSION['usuario_id']]);
        $user = $stmt->fetch();

        if (password_verify($_POST['senha_atual'], $user['senha'])) {
            $nova_senha = password_hash($_POST['nova_senha'], PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE usuarios SET senha = ? WHERE id = ?");
            $stmt->execute([$nova_senha, $_SESSION['usuario_id']]);
            $mensagem = "Senha alterada com sucesso!";
        } else {
            $mensagem = "Senha atual incorreta!";
        }
    }
}

// Buscar dados atuais
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->execute([$_SESSION['usuario_id']]);
$usuario = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
    <title>Editar Perfil</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="form-container">
        <h2>Editar Perfil</h2>
        <?php if($mensagem) echo "<p style='text-align:center; color: var(--azul-destaque);'>$mensagem</p>"; ?>
        
        <form method="POST">
            <h3>Dados Pessoais</h3>
            <input type="text" name="nome" value="<?php echo htmlspecialchars($usuario['nome']); ?>" required>
            <input type="text" name="cpf" value="<?php echo htmlspecialchars($usuario['cpf']); ?>" required>
            <input type="text" name="telefone" value="<?php echo htmlspecialchars($usuario['telefone']); ?>" required>
            <button type="submit" name="btn_dados">SALVAR DADOS</button>
        </form>

        <hr style="margin: 20px 0; border: 0; border-top: 1px solid #30363D;">

        <form method="POST">
            <h3>Alterar Senha</h3>
            <input type="password" name="senha_atual" placeholder="Senha Atual" required>
            <input type="password" name="nova_senha" placeholder="Nova Senha" required>
            <button type="submit" name="btn_senha">ALTERAR SENHA</button>
        </form>
    </div>
    <?php include 'includes/footer.php'; ?>
</body>
</html>