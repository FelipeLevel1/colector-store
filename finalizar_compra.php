<?php
session_start();
require_once 'includes/db.php';

if (!isset($_SESSION['usuario_id']) || empty($_SESSION['carrinho'])) {
    header("Location: carrinho.php");
    exit();
}

// 1. Calcula o total
$total = 0;
foreach ($_SESSION['carrinho'] as $item) {
    $total += ($item['preco'] * $item['quantidade']);
}

// 2. Insere o pedido principal
$stmt = $pdo->prepare("INSERT INTO pedidos (usuario_id, total) VALUES (?, ?)");
$stmt->execute([$_SESSION['usuario_id'], $total]);
$pedido_id = $pdo->lastInsertId();

// 3. Insere os itens do pedido
$stmt = $pdo->prepare("INSERT INTO itens_pedido (pedido_id, produto_nome, preco, quantidade) VALUES (?, ?, ?, ?)");
foreach ($_SESSION['carrinho'] as $item) {
    $stmt->execute([$pedido_id, $item['nome'], $item['preco'], $item['quantidade']]);
}

// 4. Limpa o carrinho
$_SESSION['carrinho'] = [];

header("Location: perfil.php?sucesso=pedido_realizado");
exit();
?>