<?php
session_start();
require_once 'includes/db.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = ?");
$stmt->execute([$_GET['id']]);
$produto = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($produto['nome']); ?> | Colector Store</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <style>
        .detalhes-container {
        display: flex;
        gap: 60px; 
        padding: 50px 5%;
        align-items: flex-start;
        max-width: 1200px; 
        margin: 0 auto;
    }
    .imagem-produto { 
        flex: 0 0 400px; 
    }
    .imagem-produto img { 
        width: 100%; 
        height: auto; 
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3); 
    }
    .info-produto { flex: 1; }
        .info-produto button {
            width: 100%;
            padding: 12px;
            background-color: transparent;
            border: 1px solid var(--azul-destaque);
            color: var(--azul-destaque);
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 20px;
        }
        .info-produto button:hover { background-color: var(--azul-destaque); color: var(--fundo-principal); }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="detalhes-container">
        <div class="imagem-produto">
            <img src="assets/images/<?php echo htmlspecialchars($produto['imagem_url']); ?>" alt="<?php echo htmlspecialchars($produto['nome']); ?>">
        </div>
        
        <div class="info-produto">
            <h2><?php echo htmlspecialchars($produto['nome']); ?></h2>
            <p class="preco">R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></p>
            
            <p style="margin: 20px 0; color: #C9D1D9; font-family: 'Montserrat', sans-serif;">
                <?php echo !empty($produto['descricao']) ? htmlspecialchars($produto['descricao']) : "Não requer instruções de montagem ou uso."; ?>
            </p>

            <a href="add_carrinho.php?id=<?php echo $produto['id']; ?>">
                <button type="button">ADICIONAR AO CARRINHO</button>
            </a>
        </div>
    </main>
    <?php include 'includes/footer.php'; ?>
</body>
</html>