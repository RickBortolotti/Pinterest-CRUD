<?php
require __DIR__ . '/../config/conexao.php';

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
if ($id <= 0) {
    flash('erro', 'Pin inválido.');
    redireciona('listar.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo_pin = trim($_POST['titulo'] ?? '');
    $descricao  = trim($_POST['descricao'] ?? '');
    $url        = trim($_POST['url_imagem'] ?? '');
    $link       = trim($_POST['link_origem'] ?? '');
    $id_usuario = (int) ($_POST['id_usuario'] ?? 0);

    if ($titulo_pin === '' || $url === '' || $id_usuario <= 0) {
        flash('erro', 'Informe o título, a URL da imagem e o autor do pin.');
    } else {
        // UPDATE
        // SQL: UPDATE pin SET id_usuario=?, titulo=?, descricao=?, url_imagem=?, link_origem=?
        //      WHERE id_pin=?
        $sql = "UPDATE pin
                SET id_usuario=:id_usuario, titulo=:titulo, descricao=:descricao,
                    url_imagem=:url, link_origem=:link
                WHERE id_pin=:id";
        try {
            $pdo->prepare($sql)->execute([
                ':id_usuario' => $id_usuario,
                ':titulo'     => $titulo_pin,
                ':descricao'  => $descricao !== '' ? $descricao : null,
                ':url'        => $url,
                ':link'       => $link !== '' ? $link : null,
                ':id'         => $id,
            ]);
            flash('ok', 'Pin atualizado com sucesso.');
            redireciona('listar.php');
        } catch (PDOException $ex) {
            flash('erro', 'Erro ao atualizar: ' . $ex->getMessage());
        }
    }
}

// READ: dados atuais do pin.
// SQL: SELECT * FROM pin WHERE id_pin = ?
$stmt = $pdo->prepare("SELECT * FROM pin WHERE id_pin = :id");
$stmt->execute([':id' => $id]);
$p = $stmt->fetch();

if (!$p) {
    flash('erro', 'Pin não encontrado.');
    redireciona('listar.php');
}

// Usuarios para o <select> de autor.
$usuarios = $pdo->query("SELECT id_usuario, nome FROM usuario ORDER BY nome")->fetchAll();

$raiz   = '../';
$titulo = 'Editar pin';
require __DIR__ . '/../includes/topo.php';
?>
<div class="page-head">
    <h1>Editar pin</h1>
    <a class="btn btn-ghost" href="listar.php">Voltar</a>
</div>

<form class="card form" method="post" action="editar.php">
    <input type="hidden" name="id" value="<?= (int) $p['id_pin'] ?>">
    <div class="field">
        <label>Título</label>
        <input type="text" name="titulo" value="<?= e($_POST['titulo'] ?? $p['titulo']) ?>" required>
    </div>
    <div class="field">
        <label>Autor</label>
        <select name="id_usuario" required>
            <option value="">— selecione —</option>
            <?php $autorAtual = $_POST['id_usuario'] ?? $p['id_usuario']; ?>
            <?php foreach ($usuarios as $u): ?>
                <option value="<?= (int) $u['id_usuario'] ?>"
                    <?= ($autorAtual == $u['id_usuario']) ? 'selected' : '' ?>>
                    <?= e($u['nome']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="field">
        <label>URL da imagem</label>
        <input type="text" name="url_imagem" value="<?= e($_POST['url_imagem'] ?? $p['url_imagem']) ?>" required>
    </div>
    <div class="field">
        <label>Descrição <span class="hint">(opcional)</span></label>
        <textarea name="descricao"><?= e($_POST['descricao'] ?? $p['descricao']) ?></textarea>
    </div>
    <div class="field">
        <label>Link de origem <span class="hint">(opcional)</span></label>
        <input type="text" name="link_origem" value="<?= e($_POST['link_origem'] ?? $p['link_origem']) ?>">
    </div>
    <div class="form-actions">
        <button class="btn btn-primary" type="submit">Salvar alterações</button>
        <a class="btn btn-ghost" href="listar.php">Cancelar</a>
    </div>
</form>

<?php require __DIR__ . '/../includes/rodape.php'; ?>
