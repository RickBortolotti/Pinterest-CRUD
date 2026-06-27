<?php
require __DIR__ . '/config/conexao.php';

// Contagens para o painel (READ simples)
$totUsuarios = (int) $pdo->query("SELECT COUNT(*) FROM usuario")->fetchColumn();
$totPins     = (int) $pdo->query("SELECT COUNT(*) FROM pin")->fetchColumn();

$raiz   = '';
$titulo = 'Início';
require __DIR__ . '/includes/topo.php';
?>
<section class="hero">
    <h1>Painel do Pinterest</h1>
    <p class="muted">Gerencie os usuários e os pins do sistema de descoberta visual.</p>

    <div class="stats">
        <a class="stat" href="usuarios/listar.php">
            <span class="stat-num"><?= $totUsuarios ?></span>
            <span class="stat-label">Usuários</span>
        </a>
        <a class="stat" href="pins/listar.php">
            <span class="stat-num"><?= $totPins ?></span>
            <span class="stat-label">Pins</span>
        </a>
    </div>

    <div class="quick">
        <a class="btn btn-primary" href="pins/criar.php">Publicar novo pin</a>
        <a class="btn btn-ghost" href="usuarios/criar.php">Cadastrar usuário</a>
    </div>
</section>
<?php require __DIR__ . '/includes/rodape.php'; ?>
