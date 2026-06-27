<?php
// =============================================================
//  Conexao com o banco de dados (MySQL) usando PDO
//  Configuracao padrao do XAMPP: usuario "root" e senha vazia.
//  Altere $user / $pass se o seu MySQL usar outras credenciais.
// =============================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host    = 'localhost';
$db      = 'pinterest';
$user    = 'root';
$pass    = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$opcoes = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // lanca excecao em erro
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,         // retorna arrays associativos
    PDO::ATTR_EMULATE_PREPARES   => false,                   // usa prepared statements reais
];

try {
    $pdo = new PDO($dsn, $user, $pass, $opcoes);
} catch (PDOException $e) {
    die('Erro ao conectar no banco de dados: ' . $e->getMessage()
        . '<br>Verifique se o MySQL do XAMPP esta ligado e se o banco "pinterest" foi importado.');
}

// ---------- Funcoes auxiliares ----------

// Guarda uma mensagem para ser exibida apos um redirecionamento.
function flash($tipo, $msg) {
    $_SESSION['flash'][] = ['tipo' => $tipo, 'msg' => $msg];
}

// Redireciona o navegador e encerra o script.
function redireciona($url) {
    header('Location: ' . $url);
    exit;
}

// Escapa texto para saida segura em HTML (evita XSS).
function e($valor) {
    return htmlspecialchars($valor ?? '', ENT_QUOTES, 'UTF-8');
}
