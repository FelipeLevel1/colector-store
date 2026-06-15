<?php
session_start();
require_once 'includes/db.php';

// Busca todos os produtos
$stmt = $pdo->query("SELECT * FROM produtos");
$produtos = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Colector Store</title>
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>

    <?php include 'includes/header.php'; ?>

    <main class="vitrine">
        <?php foreach ($produtos as $produto): ?>
            <div class="card-produto">
                <a href="produto.php?id=<?php echo $produto['id']; ?>" style="text-decoration: none; color: inherit;">
                    <img src="assets/images/<?php echo htmlspecialchars($produto['imagem_url']); ?>" alt="<?php echo htmlspecialchars($produto['nome']); ?>">
                    <h3><?php echo htmlspecialchars($produto['nome']); ?></h3>
                    <p class="preco">R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></p>
                </a>
                
                <a href="add_carrinho.php?id=<?php echo $produto['id']; ?>">
                    <button>ADICIONAR</button>
                </a>
            </div>
        <?php endforeach; ?>
    </main>
    <?php include 'includes/footer.php'; ?>
</body>
</html>