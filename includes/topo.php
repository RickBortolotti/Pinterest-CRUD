<?php
// Topo compartilhado. Cada pagina define antes:
//   $raiz   -> prefixo ate a raiz do app ('' na raiz, '../' nas subpastas)
//   $titulo -> titulo da aba do navegador
if (!isset($raiz))   { $raiz = ''; }
if (!isset($titulo)) { $titulo = 'Pinterest · Descoberta Visual'; }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?> · Pinterest DB</title>
    <link rel="stylesheet" href="<?= $raiz ?>assets/style.css">
</head>
<body>
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="<?= $raiz ?>index.php">
            <span class="brand-mark">P</span>
            <span class="brand-text">
                <span class="brand-name">Pinterest</span>
                <span class="brand-sub">Descoberta Visual</span>
            </span>
        </a>
        <nav class="nav">
            <a href="<?= $raiz ?>pins/listar.php">Pins</a>
            <a href="<?= $raiz ?>usuarios/listar.php">Usuários</a>
        </nav>
    </div>
</header>
<main class="container">
<?php
if (!empty($_SESSION['flash'])) {
    foreach ($_SESSION['flash'] as $f) {
        echo '<div class="alert alert-' . e($f['tipo']) . '">' . e($f['msg']) . '</div>';
    }
    unset($_SESSION['flash']);
}
?>
