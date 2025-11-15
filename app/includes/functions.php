<?php
require_once 'db.php';

function gerarQRCode($id_funcionario, $nome) {
    $url = "http://localhost:8080/public/public_detalhe_funcionario.php?id=" . $id_funcionario;
    
    // Usando API alternativa para QR Code (mais confiável)
    $qrCodeUrl = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode($url);
    
    $qrCodeImage = file_get_contents($qrCodeUrl);
    if ($qrCodeImage === false) {
        throw new Exception("Erro ao gerar QR Code");
    }
    
    $filename = 'qrcode_' . $id_funcionario . '.png';
    $filepath = __DIR__ . '/../static/qrcode/' . $filename;
    
    if (file_put_contents($filepath, $qrCodeImage) === false) {
        throw new Exception("Erro ao salvar QR Code");
    }
    
    return $filename;
}

function uploadPDF($file) {
    $target_dir = __DIR__ . "/../uploads/pdf/";
    
    // Garantir que o diretório existe
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true);
    }
    
    $filename = uniqid() . '_' . basename($file["name"]);
    $target_file = $target_dir . $filename;
    
    if ($file["size"] > 5000000) {
        throw new Exception("Arquivo muito grande. Máximo 5MB.");
    }
    
    $fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    if ($fileType != "pdf") {
        throw new Exception("Apenas arquivos PDF são permitidos.");
    }
    
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return $filename;
    } else {
        throw new Exception("Erro ao fazer upload do arquivo.");
    }
}

// Função para verificar se o MySQL está conectado
function verificarConexaoMySQL() {
    global $pdo;
    try {
        $pdo->query("SELECT 1");
        return true;
    } catch (PDOException $e) {
        return false;
    }
}
?>