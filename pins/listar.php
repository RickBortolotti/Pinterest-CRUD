<?php
require __DIR__ . '/../config/conexao.php';

// READ: lista os pins juntando os dados do autor (relacionamento pin.id_usuario -> usuario).
// SQL: SELECT p.*, u.nome AS autor, u.username
//      FROM pin p INNER JOIN usuario u ON u.id_usuario = p.id_usuario
//      ORDER BY p.data_publicacao DESC
$sql = "SELECT p.*, u.nome AS autor, u.username
        FROM pin p
        INNER JOIN usuario u ON u.id_usuario = p.id_usuario
        ORDER BY p.data_publicacao DESC";
$pins = $pdo->query($sql)->fetchAll();

$raiz   = '../';
$titulo = 'Pins';
require __DIR__ . '/../includes/topo.php';
?>
<div class="page-head">
    <h1>Pins</h1>
    <a class="btn btn-primary" href="criar.php">+ Novo pin</a>
</div>

<?php if (!$pins): ?>
    <div class="empty">Nenhum pin publicado ainda. <a href="criar.php">Publicar o primeiro</a>.</div>
<?php else: ?>
    <div class="pin-grid">
        <?php foreach ($pins as $p): ?>
            <article class="pin-card"
                     data-img="<?= e($p['url_imagem']) ?>"
                     data-titulo="<?= e($p['titulo']) ?>"
                     data-desc="<?= e($p['descricao']) ?>"
                     data-autor="<?= e($p['autor']) ?>"
                     data-user="<?= e($p['username']) ?>"
                     data-link="<?= e($p['link_origem']) ?>"
                     data-data="<?= e(date('d/m/Y H:i', strtotime($p['data_publicacao']))) ?>">
                <div class="pin-media">
                    <span class="pin-media-fallback">sem imagem</span>
                    <img src="<?= e($p['url_imagem']) ?>" alt="<?= e($p['titulo']) ?>"
                         loading="lazy" onerror="this.remove()">
                </div>
                <div class="pin-body">
                    <h3><?= e($p['titulo']) ?></h3>
                    <?php if (!empty($p['descricao'])): ?>
                        <p class="pin-desc"><?= e($p['descricao']) ?></p>
                    <?php endif; ?>
                    <div class="pin-author">
                        <span class="avatar"><?= e(mb_strtoupper(mb_substr($p['autor'], 0, 1))) ?></span>
                        <span><?= e($p['autor']) ?> · @<?= e($p['username']) ?></span>
                    </div>
                    <div class="pin-actions">
                        <a class="btn btn-ghost btn-sm" href="editar.php?id=<?= (int) $p['id_pin'] ?>">Editar</a>
                        <form method="post" action="excluir.php"
                              onsubmit="return confirm('Excluir este pin?');">
                            <input type="hidden" name="id" value="<?= (int) $p['id_pin'] ?>">
                            <button class="btn btn-danger btn-sm" type="submit">Excluir</button>
                        </form>
                    </div>
                    <div class="pin-meta">Publicado em <?= e(date('d/m/Y H:i', strtotime($p['data_publicacao']))) ?></div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- Modal de visualização ampliada do pin -->
<div id="pin-modal" class="modal" aria-hidden="true">
    <div class="modal-backdrop" data-close></div>
    <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="m-titulo">
        <button class="modal-close" data-close aria-label="Fechar">&times;</button>
        <div class="modal-media">
            <span class="pin-media-fallback">sem imagem</span>
            <img id="m-img" src="" alt="">
        </div>
        <div class="modal-info">
            <h2 id="m-titulo"></h2>
            <p id="m-desc" class="pin-desc"></p>
            <div class="pin-author">
                <span class="avatar" id="m-avatar"></span>
                <span id="m-autor"></span>
            </div>
            <a id="m-link" class="btn btn-ghost btn-sm" href="#" target="_blank" rel="noopener"
               style="display:none">Ver origem</a>
            <div class="pin-meta" id="m-data"></div>
        </div>
    </div>
</div>

<script>
(function () {
    var modal = document.getElementById('pin-modal');
    if (!modal) return;
    var img    = document.getElementById('m-img');
    var titulo = document.getElementById('m-titulo');
    var desc   = document.getElementById('m-desc');
    var autor  = document.getElementById('m-autor');
    var avatar = document.getElementById('m-avatar');
    var link   = document.getElementById('m-link');
    var dataEl = document.getElementById('m-data');

    function abrir(card) {
        var d = card.dataset;
        img.src = d.img || '';
        img.alt = d.titulo || '';
        img.style.display = '';
        img.onerror = function () { this.style.display = 'none'; };
        titulo.textContent = d.titulo || '';
        desc.textContent = d.desc || '';
        desc.style.display = d.desc ? '' : 'none';
        autor.textContent = (d.autor || '') + (d.user ? ' · @' + d.user : '');
        avatar.textContent = (d.autor || '?').trim().charAt(0).toUpperCase();
        if (d.link) { link.href = d.link; link.style.display = ''; }
        else { link.style.display = 'none'; }
        dataEl.textContent = d.data ? ('Publicado em ' + d.data) : '';
        modal.classList.add('aberto');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }
    function fechar() {
        modal.classList.remove('aberto');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        img.src = '';
    }

    document.querySelectorAll('.pin-card').forEach(function (card) {
        card.addEventListener('click', function (e) {
            // Nao abre o modal se o clique foi nos botoes de editar/excluir
            if (e.target.closest('.pin-actions')) return;
            abrir(card);
        });
    });
    modal.addEventListener('click', function (e) {
        if (e.target.hasAttribute('data-close')) fechar();
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') fechar();
    });
})();
</script>

<?php require __DIR__ . '/../includes/rodape.php'; ?>
