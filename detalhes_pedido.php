<?php
session_start();
require_once 'includes/db.php';

if (!isset($_SESSION['usuario_id']) || !isset($_GET['id'])) {
    header("Location: perfil.php");
    exit();
}

$pedido_id = $_GET['id'];

// Busca os itens do pedido
$stmt = $pdo->prepare("SELECT * FROM itens_pedido WHERE pedido_id = ?");
$stmt->execute([$pedido_id]);
$itens = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
    <meta charset="UTF-8">
    <title>Detalhes do Pedido | Colector Store</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="form-container" style="max-width: 600px;">
        <h2>Detalhes do Pedido #<?php echo htmlspecialchars($pedido_id); ?></h2>
        
        <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
            <thead>
                <tr style="border-bottom: 1px solid #30363D;">
                    <th style="text-align:left; padding: 10px;">Produto</th>
                    <th style="text-align:center; padding: 10px;">Qtd</th>
                    <th style="text-align:right; padding: 10px;">Preço Unit.</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($itens as $item): ?>
                    <tr style="border-bottom: 1px solid #30363D;">
                        <td style="padding: 10px;"><?php echo htmlspecialchars($item['produto_nome']); ?></td>
                        <td style="text-align:center; padding: 10px;"><?php echo $item['quantidade']; ?></td>
                        <td style="text-align:right; padding: 10px;">R$ <?php echo number_format($item['preco'], 2, ',', '.'); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <div style="margin-top: 20px; text-align: center;">
            <a href="perfil.php" style="color: var(--azul-destaque); text-decoration: none;">&larr; Voltar ao perfil</a>
        </div>
    </main>
    <?php include 'includes/footer.php'; ?>
</body>
</html>