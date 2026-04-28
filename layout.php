<?php
// layout.php — Arquivo de layout compartilhado
// FRAMEWORK ESCOLHIDO: Bootstrap 5
// Importado via CDN: https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css

// Inicia sessão se ainda não estiver iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($titulo_pagina) ? htmlspecialchars($titulo_pagina) . ' — ' : '' ?>To-Do List</title>

    <!-- Bootstrap 5 CSS (framework obrigatório) -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        body { background-color: #f5f7fa; }
        .navbar-brand { font-weight: 700; letter-spacing: .5px; }
        .table th { background-color: #343a40; color: #fff; }
        .card { border: none; box-shadow: 0 2px 8px rgba(0,0,0,.08); }
    </style>
</head>
<body>

<!-- Navbar dinâmica -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="bi bi-check2-square me-1"></i> To-Do List
        </a>
        <?php if (isset($_SESSION['usuario_id'])): ?>
        <div class="ms-auto d-flex align-items-center gap-3">
            <span class="text-light">
                <i class="bi bi-person-circle me-1"></i>
                <?= htmlspecialchars($_SESSION['usuario']) ?>
            </span>
            <a href="logout.php" class="btn btn-outline-light btn-sm">
                <i class="bi bi-box-arrow-right me-1"></i> Sair
            </a>
        </div>
        <?php endif; ?>
    </div>
</nav>
