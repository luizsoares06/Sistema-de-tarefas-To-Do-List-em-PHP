<?php
// index.php — Listagem de tarefas (página principal)
// FRAMEWORK: Bootstrap 5 (declarado aqui conforme exigência)
// CDN: https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css

$titulo_pagina = "Minhas Tarefas";
require_once "layout.php";   // inclui head, navbar e session_start
require_once "conexao.php";

// Proteção de sessão
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

// Buscar tarefas do usuário logado
$stmt = $pdo->prepare(
    "SELECT id, titulo, descricao, status, criado_em
     FROM tarefas
     WHERE usuario_id = ?
     ORDER BY criado_em DESC"
);
$stmt->execute([$_SESSION['usuario_id']]);
$tarefas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">
    <!-- Cabeçalho da página -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0">
            <i class="bi bi-list-task me-1"></i> Minhas Tarefas
        </h4>
        <a href="nova.php" class="btn btn-success">
            <i class="bi bi-plus-lg me-1"></i> Nova Tarefa
        </a>
    </div>

    <!-- Card com a tabela -->
    <div class="card">
        <div class="card-body p-0">
            <?php if (empty($tarefas)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                    Nenhuma tarefa cadastrada ainda.
                    <a href="nova.php" class="d-block mt-2">Criar minha primeira tarefa</a>
                </div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-3" style="width:35%">Título</th>
                            <th>Status</th>
                            <th>Data de Criação</th>
                            <th class="text-end pe-3">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tarefas as $t): ?>
                        <tr>
                            <td class="ps-3 fw-semibold"><?= htmlspecialchars($t['titulo']) ?></td>
                            <td>
                                <?php if ($t['status'] === 'concluida'): ?>
                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle me-1"></i>Concluída
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">
                                        <i class="bi bi-clock me-1"></i>Pendente
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-muted small">
                                <?= date('d/m/Y H:i', strtotime($t['criado_em'])) ?>
                            </td>
                            <td class="text-end pe-3">
                                <a href="editar.php?id=<?= $t['id'] ?>"
                                   class="btn btn-sm btn-outline-primary me-1">
                                    <i class="bi bi-pencil"></i> Editar
                                </a>
                                <?php if ($t['status'] !== 'concluida'): ?>
                                <a href="concluir.php?id=<?= $t['id'] ?>"
                                   class="btn btn-sm btn-outline-success me-1"
                                   onclick="return confirm('Marcar como concluída?')">
                                    <i class="bi bi-check2"></i> Concluir
                                </a>
                                <?php endif; ?>
                                <a href="excluir.php?id=<?= $t['id'] ?>"
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Excluir esta tarefa?')">
                                    <i class="bi bi-trash"></i> Excluir
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once "footer.php"; ?>
