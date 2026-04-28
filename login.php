<?php
// login.php — Autenticação com MD5 e sessão
// FRAMEWORK: Bootstrap 5

require_once "conexao.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Já logado? Vai direto para index
if (isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}

$erro = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $senha    = md5($_POST['senha'] ?? '');

    if ($usuario === '' || $_POST['senha'] === '') {
        $erro = "Preencha todos os campos.";
    } else {
        $stmt = $pdo->prepare("SELECT id, usuario FROM usuarios WHERE usuario = ? AND senha = ?");
        $stmt->execute([$usuario, $senha]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            session_start();          // inicia a sessão oficial
            $_SESSION['usuario_id'] = $user['id'];
            $_SESSION['usuario']    = $user['usuario'];
            header("Location: index.php");
            exit;
        } else {
            $erro = "Usuário ou senha inválidos.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — To-Do List</title>
    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #1e3a5f 0%, #0d1b2a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card shadow-lg">
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <i class="bi bi-check2-square fs-1 text-primary"></i>
                        <h3 class="fw-bold mt-2">To-Do List</h3>
                        <p class="text-muted small">Faça login para continuar</p>
                    </div>

                    <?php if ($erro): ?>
                        <div class="alert alert-danger d-flex align-items-center" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <?= htmlspecialchars($erro) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" novalidate>
                        <div class="mb-3">
                            <label for="usuario" class="form-label fw-semibold">Usuário</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" id="usuario" name="usuario"
                                       class="form-control"
                                       placeholder="Digite seu usuário"
                                       value="<?= htmlspecialchars($_POST['usuario'] ?? '') ?>"
                                       required autofocus>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label for="senha" class="form-label fw-semibold">Senha</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password" id="senha" name="senha"
                                       class="form-control"
                                       placeholder="Digite sua senha"
                                       required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 fw-semibold">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Entrar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
