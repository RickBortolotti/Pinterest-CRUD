<?php
require __DIR__ . '/../config/conexao.php';

// DELETE: aceita apenas POST (evita exclusao acidental por link/GET).
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redireciona('listar.php');
}

$id = (int) ($_POST['id'] ?? 0);

if ($id > 0) {
    // SQL: DELETE FROM usuario WHERE id_usuario = ?
    // Obs.: as FKs com ON DELETE CASCADE removem automaticamente os pins,
    // curtidas, comentarios etc. relacionados a este usuario.
    $stmt = $pdo->prepare("DELETE FROM usuario WHERE id_usuario = :id");
    $stmt->execute([':id' => $id]);
    flash('ok', 'Usuário excluído com sucesso.');
} else {
    flash('erro', 'Usuário inválido.');
}

redireciona('listar.php');
