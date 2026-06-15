<?php
// Garantimos que a sessão esteja ativa para checar o login
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<header class="navbar">
    <div class="logo">
        <a href="index.php"><img src="assets/images/logo.png" alt="Colector Store"></a>
    </div>
    
    <nav class="menu">
        <a href="index.php">HOME</a>
        <a href="sobre.php">SOBRE</a>
        <a href="contato.php">CONTATO</a>
    </nav>

    <div class="user-actions" style="display: flex; align-items: center; gap: 20px; position: relative;">
        
        <div class="perfil-container">
            <a href="#" onclick="document.getElementById('dropdown-perfil').classList.toggle('show'); return false;" 
               style="color: var(--texto-branco); display: flex; align-items: center; cursor: pointer;">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
            </a>

            <div id="dropdown-perfil" style="display: none; position: absolute; right: 0; top: 100%; margin-top: 10px; background: var(--fundo-card); border: 1px solid #30363D; border-radius: 8px; padding: 10px; min-width: 120px; z-index: 1000;">
                <?php if (isset($_SESSION['usuario_id'])): ?>
                    <a href="perfil.php" style="color: var(--texto-branco); display: block; padding: 5px 0; text-decoration: none; font-size: 0.9rem;">Perfil</a>
                    <a href="logout.php" style="color: var(--azul-destaque); display: block; padding: 5px 0; text-decoration: none; font-size: 0.9rem;">Sair</a>
                <?php else: ?>
                    <a href="login.php" style="color: var(--texto-branco); display: block; padding: 5px 0; text-decoration: none; font-size: 0.9rem;">Entrar</a>
                <?php endif; ?>
            </div>
        </div>
        
        <a href="carrinho.php" style="color: var(--texto-branco); display: flex; align-items: center;">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                <circle cx="9" cy="21" r="1"></circle>
                <circle cx="20" cy="21" r="1"></circle>
            </svg>
        </a>
    </div>
</header>