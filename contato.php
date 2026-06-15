<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
    <title>Contato | Colector Store</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="form-container" style="max-width: 600px;">
        <h2>Entre em Contato</h2>
        <form action="#" method="POST" style="margin-top: 20px;">
            <label>Seu Nome:</label><br>
            <input type="text" name="nome" style="width: 100%; padding: 10px; margin-bottom: 15px;"><br>
            
            <label>Sua Mensagem:</label><br>
            <textarea name="mensagem" rows="5" style="width: 100%; padding: 10px; margin-bottom: 15px;"></textarea><br>
            
            <button type="submit" style="background: var(--azul-destaque); color: #fff; padding: 10px 20px; border: none; cursor: pointer;">ENVIAR</button>
        </form>
    </main>
    <?php include 'includes/footer.php'; ?>
</body>
</html>