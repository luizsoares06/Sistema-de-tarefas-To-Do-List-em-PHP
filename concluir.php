<?php
// concluir.php — Marca tarefa como concluída

require_once "conexao.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Proteção de sessão
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    $stmt = $pdo->prepare(
        "UPDATE tarefas SET status = 'concluida' WHERE id = ? AND usuario_id = ?"
    );
    $stmt->execute([$id, $_SESSION['usuario_id']]);
}

header("Location: index.php");
exit;
