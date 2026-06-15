<?php
session_start();
require_once 'includes/db.php';

// Proteção: redireciona se não estiver logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

// Busca dados do usuário
$stmt = $pdo->prepare("SELECT nome, email, cpf, telefone FROM usuarios WHERE id = ?");
$stmt->execute([$_SESSION['usuario_id']]);
$usuario = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
    <title>Meu Perfil | Colector Store</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="form-container" style="max-width: 600px;">
        <h2>Meu Perfil</h2>
        
        <div style="margin-top: 20px;">
            <p><strong>Nome:</strong> <?php echo htmlspecialchars($usuario['nome']); ?></p>
            <p><strong>E-mail:</strong> <?php echo htmlspecialchars($usuario['email']); ?></p>
            <p><strong>CPF:</strong> <?php echo htmlspecialchars($usuario['cpf']); ?></p>
            <p><strong>Telefone:</strong> <?php echo htmlspecialchars($usuario['telefone']); ?></p>
        </div>

        <div style="margin-top: 25px; display: flex; gap: 10px;">
            <a href="editar_perfil.php" style="flex: 1; text-align: center; background: var(--azul-destaque); color: var(--fundo-principal); padding: 10px; border-radius: 4px; text-decoration: none; font-weight: bold;">EDITAR DADOS</a>
            <a href="logout.php" style="flex: 1; text-align: center; border: 1px solid #ff4d4d; color: #ff4d4d; padding: 10px; border-radius: 4px; text-decoration: none;">Sair</a>
        </div>

        <div style="margin-top: 40px; border-top: 1px solid #30363D; padding-top: 20px;">
            <h3>Meus Pedidos</h3>
            <?php
            $stmt = $pdo->prepare("SELECT * FROM pedidos WHERE usuario_id = ? ORDER BY data_pedido DESC");
            $stmt->execute([$_SESSION['usuario_id']]);
            $pedidos = $stmt->fetchAll();

            if ($pedidos): ?>
                <table style="width: 100%; margin-top: 15px; border-collapse: collapse;">
                    <?php foreach ($pedidos as $pedido): ?>
                        <tr style="border-bottom: 1px solid #30363D;">
                            <td style="padding: 10px 0;">
                                <a href="detalhes_pedido.php?id=<?php echo $pedido['id']; ?>" style="color: var(--texto-branco); text-decoration: none;">Pedido #<?php echo $pedido['id']; ?></a>
                            </td>
                            <td style="padding: 10px 0;">Data: <?php echo date('d/m/Y', strtotime($pedido['data_pedido'])); ?></td>
                            <td style="padding: 10px 0; text-align: right; color: var(--azul-destaque);">R$ <?php echo number_format($pedido['total'], 2, ',', '.'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php else: ?>
                <p style="margin-top: 10px; font-size: 0.9rem;">Você ainda não realizou nenhum pedido.</p>
            <?php endif; ?>
        </div>
    </main>
    <?php include 'includes/footer.php'; ?>
</body>
</html>