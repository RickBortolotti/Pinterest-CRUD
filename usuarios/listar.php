<?php
require __DIR__ . '/../config/conexao.php';

// READ: lista os usuarios. A subconsulta conta quantos pins cada usuario tem,
// evidenciando o relacionamento usuario (1) -> pin (N).
$sql = "SELECT u.*,
               (SELECT COUNT(*) FROM pin p WHERE p.id_usuario = u.id_usuario) AS total_pins
        FROM usuario u
        ORDER BY u.nome";
$usuarios = $pdo->query($sql)->fetchAll();

$raiz   = '../';
$titulo = 'Usuários';
require __DIR__ . '/../includes/topo.php';
?>
<div class="page-head">
    <h1>Usuários</h1>
    <a class="btn btn-primary" href="criar.php">+ Novo usuário</a>
</div>

<?php if (!$usuarios): ?>
    <div class="empty">Nenhum usuário cadastrado ainda. <a href="criar.php">Cadastrar o primeiro</a>.</div>
<?php else: ?>
    <div class="user-list">
        <?php foreach ($usuarios as $u): ?>
            <div class="card user-card">
                <div class="avatar"><?= e(mb_strtoupper(mb_substr($u['nome'], 0, 1))) ?></div>
                <div class="user-info">
                    <strong><?= e($u['nome']) ?></strong>
                    <span class="muted">@<?= e($u['username']) ?></span>
                    <span class="muted"><?= e($u['email']) ?></span>
                    <?php if (!empty($u['bio'])): ?>
                        <p class="bio"><?= e($u['bio']) ?></p>
                    <?php endif; ?>
                    <span class="chip"><?= (int) $u['total_pins'] ?> pin(s)</span>
                </div>
                <div class="card-actions">
                    <a class="btn btn-ghost btn-sm" href="editar.php?id=<?= (int) $u['id_usuario'] ?>">Editar</a>
                    <form method="post" action="excluir.php"
                          onsubmit="return confirm('Excluir este usuário? Os pins dele também serão removidos.');">
                        <input type="hidden" name="id" value="<?= (int) $u['id_usuario'] ?>">
                        <button class="btn btn-danger btn-sm" type="submit">Excluir</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/../includes/rodape.php'; ?>
