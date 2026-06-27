<?php
require __DIR__ . '/../config/conexao.php';

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
if ($id <= 0) {
    flash('erro', 'Usuário inválido.');
    redireciona('listar.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome     = trim($_POST['nome'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $senha    = $_POST['senha'] ?? '';
    $bio      = trim($_POST['bio'] ?? '');
    $foto     = trim($_POST['foto_perfil'] ?? '');

    if ($nome === '' || $username === '' || $email === '') {
        flash('erro', 'Preencha nome, username e e-mail.');
    } else {
        if ($senha !== '') {
            // UPDATE (com troca de senha)
            // SQL: UPDATE usuario SET nome=?, username=?, email=?, senha=?, bio=?, foto_perfil=?
            //      WHERE id_usuario=?
            $sql = "UPDATE usuario
                    SET nome=:nome, username=:username, email=:email,
                        senha=:senha, bio=:bio, foto_perfil=:foto
                    WHERE id_usuario=:id";
            $params = [':senha' => password_hash($senha, PASSWORD_DEFAULT)];
        } else {
            // UPDATE (mantendo a senha atual)
            // SQL: UPDATE usuario SET nome=?, username=?, email=?, bio=?, foto_perfil=?
            //      WHERE id_usuario=?
            $sql = "UPDATE usuario
                    SET nome=:nome, username=:username, email=:email,
                        bio=:bio, foto_perfil=:foto
                    WHERE id_usuario=:id";
            $params = [];
        }
        $params += [
            ':nome'     => $nome,
            ':username' => $username,
            ':email'    => $email,
            ':bio'      => $bio !== '' ? $bio : null,
            ':foto'     => $foto !== '' ? $foto : null,
            ':id'       => $id,
        ];
        try {
            $pdo->prepare($sql)->execute($params);
            flash('ok', 'Usuário atualizado com sucesso.');
            redireciona('listar.php');
        } catch (PDOException $ex) {
            if ($ex->getCode() === '23000') {
                flash('erro', 'Username ou e-mail já em uso por outro usuário.');
            } else {
                flash('erro', 'Erro ao atualizar: ' . $ex->getMessage());
            }
        }
    }
}

// READ: busca os dados atuais do usuario para preencher o formulario.
// SQL: SELECT * FROM usuario WHERE id_usuario = ?
$stmt = $pdo->prepare("SELECT * FROM usuario WHERE id_usuario = :id");
$stmt->execute([':id' => $id]);
$u = $stmt->fetch();

if (!$u) {
    flash('erro', 'Usuário não encontrado.');
    redireciona('listar.php');
}

$raiz   = '../';
$titulo = 'Editar usuário';
require __DIR__ . '/../includes/topo.php';
?>
<div class="page-head">
    <h1>Editar usuário</h1>
    <a class="btn btn-ghost" href="listar.php">Voltar</a>
</div>

<form class="card form" method="post" action="editar.php">
    <input type="hidden" name="id" value="<?= (int) $u['id_usuario'] ?>">
    <div class="field">
        <label>Nome completo</label>
        <input type="text" name="nome" value="<?= e($_POST['nome'] ?? $u['nome']) ?>" required>
    </div>
    <div class="field">
        <label>Username</label>
        <input type="text" name="username" value="<?= e($_POST['username'] ?? $u['username']) ?>" required>
    </div>
    <div class="field">
        <label>E-mail</label>
        <input type="email" name="email" value="<?= e($_POST['email'] ?? $u['email']) ?>" required>
    </div>
    <div class="field">
        <label>Senha <span class="hint">(deixe em branco para manter a atual)</span></label>
        <input type="password" name="senha">
    </div>
    <div class="field">
        <label>Bio <span class="hint">(opcional)</span></label>
        <textarea name="bio"><?= e($_POST['bio'] ?? $u['bio']) ?></textarea>
    </div>
    <div class="field">
        <label>URL da foto de perfil <span class="hint">(opcional)</span></label>
        <input type="text" name="foto_perfil" value="<?= e($_POST['foto_perfil'] ?? $u['foto_perfil']) ?>"
               placeholder="https://...">
    </div>
    <div class="form-actions">
        <button class="btn btn-primary" type="submit">Salvar alterações</button>
        <a class="btn btn-ghost" href="listar.php">Cancelar</a>
    </div>
</form>

<?php require __DIR__ . '/../includes/rodape.php'; ?>
