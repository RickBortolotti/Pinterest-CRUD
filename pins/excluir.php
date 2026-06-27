<?php
require __DIR__ . '/../config/conexao.php';

// DELETE: aceita apenas POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redireciona('listar.php');
}

$id = (int) ($_POST['id'] ?? 0);

if ($id > 0) {
    // SQL: DELETE FROM pin WHERE id_pin = ?
    $stmt = $pdo->prepare("DELETE FROM pin WHERE id_pin = :id");
    $stmt->execute([':id' => $id]);
    flash('ok', 'Pin excluído com sucesso.');
} else {
    flash('erro', 'Pin inválido.');
}

redireciona('listar.php');
