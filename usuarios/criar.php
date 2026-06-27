<?php
require __DIR__ . '/../config/conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome     = trim($_POST['nome'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $senha    = $_POST['senha'] ?? '';
    $bio      = trim($_POST['bio'] ?? '');
    $foto     = trim($_POST['foto_perfil'] ?? '');

    if ($nome === '' || $username === '' || $email === '' || $senha === '') {
        flash('erro', 'Preencha nome, username, e-mail e senha.');
    } else {
        // CREATE
        // SQL: INSERT INTO usuario (nome, username, email, senha, bio, foto_perfil)
        //      VALUES (?, ?, ?, ?, ?, ?)
        $sql = "INSERT INTO usuario (nome, username, email, senha, bio, foto_perfil)
                VALUES (:nome, :username, :email, :senha, :bio, :foto)";
        $stmt = $pdo->prepare($sql);
        try {
            $stmt->execute([
                ':nome'     => $nome,
                ':username' => $username,
                ':email'    => $email,
                ':senha'    => password_hash($senha, PASSWORD_DEFAULT), // senha guardada com hash
                ':bio'      => $bio !== '' ? $bio : null,
                ':foto'     => $foto !== '' ? $foto : null,
            ]);
            flash('ok', 'Usuário cadastrado com sucesso.');
            redireciona('listar.php');
        } catch (PDOException $ex) {
            if ($ex->getCode() === '23000') {
                flash('erro', 'Já existe um usuário com esse username ou e-mail.');
            } else {
                flash('erro', 'Erro ao salvar: ' . $ex->getMessage());
            }
        }
    }
}

$raiz   = '../';
$titulo = 'Novo usuário';
require __DIR__ . '/../includes/topo.php';
?>
<div class="page-head">
    <h1>Novo usuário</h1>
    <a class="btn btn-ghost" href="listar.php">Voltar</a>
</div>

<form class="card form" method="post">
    <div class="field">
        <label>Nome completo</label>
        <input type="text" name="nome" value="<?= e($_POST['nome'] ?? '') ?>" required>
    </div>
    <div class="field">
        <label>Username</label>
        <input type="text" name="username" value="<?= e($_POST['username'] ?? '') ?>" required>
    </div>
    <div class="field">
        <label>E-mail</label>
        <input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required>
    </div>
    <div class="field">
        <label>Senha</label>
        <input type="password" name="senha" required>
    </div>
    <div class="field">
        <label>Bio <span class="hint">(opcional)</span></label>
        <textarea name="bio"><?= e($_POST['bio'] ?? '') ?></textarea>
    </div>
    <div class="field">
        <label>URL da foto de perfil <span class="hint">(opcional)</span></label>
        <input type="text" name="foto_perfil" value="<?= e($_POST['foto_perfil'] ?? '') ?>"
               placeholder="https://...">
    </div>
    <div class="form-actions">
        <button class="btn btn-primary" type="submit">Salvar usuário</button>
        <a class="btn btn-ghost" href="listar.php">Cancelar</a>
    </div>
</form>

<?php require __DIR__ . '/../includes/rodape.php'; ?>
