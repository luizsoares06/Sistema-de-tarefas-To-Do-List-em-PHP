<?php
// nova.php — Cadastro de nova tarefa

$titulo_pagina = "Nova Tarefa";
require_once "layout.php";
require_once "conexao.php";

// Proteção de sessão
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$erro = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo    = trim($_POST['titulo'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');

    if ($titulo === '') {
        $erro = "O título é obrigatório.";
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO tarefas (titulo, descricao, usuario_id) VALUES (?, ?, ?)"
        );
        $stmt->execute([$titulo, $descricao, $_SESSION['usuario_id']]);
        header("Location: index.php");
        exit;
    }
}
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">

            <div class="d-flex align-items-center mb-3 gap-2">
                <a href="index.php" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <h4 class="fw-bold mb-0">Nova Tarefa</h4>
            </div>

            <div class="card">
                <div class="card-body p-4">

                    <?php if ($erro): ?>
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <?= htmlspecialchars($erro) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" novalidate>
                        <div class="mb-3">
                            <label for="titulo" class="form-label fw-semibold">
                                Título <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="titulo" name="titulo"
                                   class="form-control"
                                   placeholder="Ex.: Estudar para a prova"
                                   value="<?= htmlspecialchars($_POST['titulo'] ?? '') ?>"
                                   required autofocus>
                        </div>
                        <div class="mb-4">
                            <label for="descricao" class="form-label fw-semibold">Descrição</label>
                            <textarea id="descricao" name="descricao"
                                      class="form-control" rows="4"
                                      placeholder="Detalhes opcionais..."><?= htmlspecialchars($_POST['descricao'] ?? '') ?></textarea>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success fw-semibold">
                                <i class="bi bi-plus-lg me-1"></i> Salvar Tarefa
                            </button>
                            <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once "footer.php"; ?>
