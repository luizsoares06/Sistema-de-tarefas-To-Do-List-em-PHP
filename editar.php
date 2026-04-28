<?php
// editar.php — Edição de tarefa existente

$titulo_pagina = "Editar Tarefa";
require_once "layout.php";
require_once "conexao.php";

// Proteção de sessão
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$id = intval($_GET['id'] ?? 0);

// Busca a tarefa garantindo que pertence ao usuário logado
$stmt = $pdo->prepare(
    "SELECT * FROM tarefas WHERE id = ? AND usuario_id = ?"
);
$stmt->execute([$id, $_SESSION['usuario_id']]);
$tarefa = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$tarefa) {
    header("Location: index.php");
    exit;
}

$erro = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo    = trim($_POST['titulo'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $status    = $_POST['status'] ?? 'pendente';

    if (!in_array($status, ['pendente', 'concluida'])) {
        $status = 'pendente';
    }

    if ($titulo === '') {
        $erro = "O título é obrigatório.";
    } else {
        $stmt = $pdo->prepare(
            "UPDATE tarefas SET titulo = ?, descricao = ?, status = ? WHERE id = ? AND usuario_id = ?"
        );
        $stmt->execute([$titulo, $descricao, $status, $id, $_SESSION['usuario_id']]);
        header("Location: index.php");
        exit;
    }
}

// Preenche com dados do POST (em caso de erro) ou com os dados originais
$titulo    = $_POST['titulo']    ?? $tarefa['titulo'];
$descricao = $_POST['descricao'] ?? $tarefa['descricao'];
$status    = $_POST['status']    ?? $tarefa['status'];
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">

            <div class="d-flex align-items-center mb-3 gap-2">
                <a href="index.php" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <h4 class="fw-bold mb-0">Editar Tarefa</h4>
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
                                   value="<?= htmlspecialchars($titulo) ?>"
                                   required autofocus>
                        </div>
                        <div class="mb-3">
                            <label for="descricao" class="form-label fw-semibold">Descrição</label>
                            <textarea id="descricao" name="descricao"
                                      class="form-control" rows="4"><?= htmlspecialchars($descricao) ?></textarea>
                        </div>
                        <div class="mb-4">
                            <label for="status" class="form-label fw-semibold">Status</label>
                            <select id="status" name="status" class="form-select">
                                <option value="pendente"
                                    <?= $status === 'pendente' ? 'selected' : '' ?>>
                                    ⏳ Pendente
                                </option>
                                <option value="concluida"
                                    <?= $status === 'concluida' ? 'selected' : '' ?>>
                                    ✅ Concluída
                                </option>
                            </select>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary fw-semibold">
                                <i class="bi bi-save me-1"></i> Salvar Alterações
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
