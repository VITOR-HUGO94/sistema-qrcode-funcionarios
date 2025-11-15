<?php
include '../includes/auth.php';
redirectIfNotLoggedIn();

include '../includes/db.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: index.php');
    exit;
}

// Busca o funcionário para obter os nomes dos arquivos
$stmt = $pdo->prepare("SELECT * FROM funcionarios WHERE id = ?");
$stmt->execute([$id]);
$funcionario = $stmt->fetch();

if ($funcionario) {
    // Remove o arquivo de certificado se existir
    if ($funcionario['certificado_pdf']) {
        $certificado_path = "/var/www/html/uploads/pdf/" . $funcionario['certificado_pdf'];
        if (file_exists($certificado_path)) {
            unlink($certificado_path);
        }
    }
    
    // Remove o arquivo de QR Code se existir
    if ($funcionario['qrcode']) {
        $qrcode_path = "/var/www/html/static/qrcode/" . $funcionario['qrcode'];
        if (file_exists($qrcode_path)) {
            unlink($qrcode_path);
        }
    }
    
    // Exclui o registro do banco de dados
    $stmt = $pdo->prepare("DELETE FROM funcionarios WHERE id = ?");
    $stmt->execute([$id]);
}

header('Location: index.php');
exit;