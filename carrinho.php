<?php
session_start();
require_once 'includes/db.php';

// Verifica se o carrinho existe
if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
    <title>Meu Carrinho | Colector Store</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>

    <?php include 'includes/header.php'; ?>

    <main class="form-container" style="max-width: 900px;">
        <h2>🛒 Seu Carrinho</h2>
        
        <?php if (empty($_SESSION['carrinho'])): ?>
            <p style="text-align:center; margin-top: 20px;">Seu carrinho está vazio.</p>
            <div style="text-align:center; margin-top: 20px;">
                <a href="index.php" style="color: var(--azul-destaque);">Voltar para a loja</a>
            </div>
        <?php else: ?>
            <table style="width: 100%; border-collapse: collapse; margin-top: 20px; color: var(--texto-branco);">
                <thead>
                    <tr style="border-bottom: 1px solid #30363D;">
                        <th style="text-align:left; padding: 10px;">Produto</th>
                        <th style="padding: 10px;">Qtd</th>
                        <th style="padding: 10px;">Preço</th>
                        <th style="padding: 10px;">Ação</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total_geral = 0;
                    foreach ($_SESSION['carrinho'] as $id => $item): 
                        $subtotal = $item['preco'] * $item['quantidade'];
                        $total_geral += $subtotal;
                    ?>
                        <tr style="border-bottom: 1px solid #30363D;">
                            <td style="padding: 10px;"><?php echo htmlspecialchars($item['nome']); ?></td>
                            <td style="text-align:center; padding: 10px;"><?php echo $item['quantidade']; ?></td>
                            <td style="text-align:center; padding: 10px;">R$ <?php echo number_format($subtotal, 2, ',', '.'); ?></td>
                            <td style="text-align:center; padding: 10px;">
                                <a href="remover_carrinho.php?id=<?php echo $id; ?>" style="color: #ff4d4d; text-decoration: none; font-size: 0.8rem;">Remover</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div style="margin-top: 30px; text-align: right; border-top: 2px solid #30363D; padding-top: 15px;">
                <h3 style="color: var(--azul-destaque);">Total: R$ <?php echo number_format($total_geral, 2, ',', '.'); ?></h3>
                
                <a href="finalizar_compra.php" style="display: inline-block; margin-top: 15px; background: var(--azul-destaque); color: var(--fundo-principal); padding: 12px 25px; border-radius: 4px; text-decoration: none; font-weight: bold;">FINALIZAR COMPRA</a>
            </div>
        <?php endif; ?>
    </main>
    <?php include 'includes/footer.php'; ?>
</body>
</html>