<?php
require __DIR__ . '/../config/conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo_pin = trim($_POST['titulo'] ?? '');
    $descricao  = trim($_POST['descricao'] ?? '');
    $url        = trim($_POST['url_imagem'] ?? '');
    $link       = trim($_POST['link_origem'] ?? '');
    $id_usuario = (int) ($_POST['id_usuario'] ?? 0);

    if ($titulo_pin === '' || $url === '' || $id_usuario <= 0) {
        flash('erro', 'Informe o título, a URL da imagem e o autor do pin.');
    } else {
        // CREATE
        // SQL: INSERT INTO pin (id_usuario, titulo, descricao, url_imagem, link_origem)
        //      VALUES (?, ?, ?, ?, ?)
        $sql = "INSERT INTO pin (id_usuario, titulo, descricao, url_imagem, link_origem)
                VALUES (:id_usuario, :titulo, :descricao, :url, :link)";
        try {
            $pdo->prepare($sql)->execute([
                ':id_usuario' => $id_usuario,
                ':titulo'     => $titulo_pin,
                ':descricao'  => $descricao !== '' ? $descricao : null,
                ':url'        => $url,
                ':link'       => $link !== '' ? $link : null,
            ]);
            flash('ok', 'Pin publicado com sucesso.');
            redireciona('listar.php');
        } catch (PDOException $ex) {
            flash('erro', 'Erro ao salvar: ' . $ex->getMessage());
        }
    }
}

// Carrega os usuarios para o <select> de autor (chave estrangeira pin.id_usuario).
// SQL: SELECT id_usuario, nome FROM usuario ORDER BY nome
$usuarios = $pdo->query("SELECT id_usuario, nome FROM usuario ORDER BY nome")->fetchAll();

$raiz   = '../';
$titulo = 'Novo pin';
require __DIR__ . '/../includes/topo.php';
?>
<div class="page-head">
    <h1>Novo pin</h1>
    <a class="btn btn-ghost" href="listar.php">Voltar</a>
</div>

<?php if (!$usuarios): ?>
    <div class="empty">
        Você precisa de pelo menos um usuário para publicar um pin.
        <a href="../usuarios/criar.php">Cadastrar um usuário</a>.
    </div>
<?php else: ?>
    <form class="card form" method="post">
        <div class="field">
            <label>Título</label>
            <input type="text" name="titulo" value="<?= e($_POST['titulo'] ?? '') ?>" required>
        </div>
        <div class="field">
            <label>Autor</label>
            <select name="id_usuario" required>
                <option value="">— selecione —</option>
                <?php foreach ($usuarios as $u): ?>
                    <option value="<?= (int) $u['id_usuario'] ?>"
                        <?= (($_POST['id_usuario'] ?? '') == $u['id_usuario']) ? 'selected' : '' ?>>
                        <?= e($u['nome']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label>URL da imagem</label>
            <input type="text" name="url_imagem" value="<?= e($_POST['url_imagem'] ?? '') ?>"
                   placeholder="https://..." required>
        </div>
        <div class="field">
            <label>Descrição <span class="hint">(opcional)</span></label>
            <textarea name="descricao"><?= e($_POST['descricao'] ?? '') ?></textarea>
        </div>
        <div class="field">
            <label>Link de origem <span class="hint">(opcional)</span></label>
            <input type="text" name="link_origem" value="<?= e($_POST['link_origem'] ?? '') ?>"
                   placeholder="https://...">
        </div>
        <div class="form-actions">
            <button class="btn btn-primary" type="submit">Publicar pin</button>
            <a class="btn btn-ghost" href="listar.php">Cancelar</a>
        </div>
    </form>
<?php endif; ?>

<?php require __DIR__ . '/../includes/rodape.php'; ?>
