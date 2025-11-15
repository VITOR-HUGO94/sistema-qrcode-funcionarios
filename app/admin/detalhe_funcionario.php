<?php
include '../includes/auth.php';
redirectIfNotLoggedIn();

include '../includes/db.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM funcionarios WHERE id = ?");
$stmt->execute([$id]);
$funcionario = $stmt->fetch();

if (!$funcionario) {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Detalhes do Funcionário</title>
    <link rel="stylesheet" href="/static/css/style.css">
</head>
<body>
    <div class="container">
        <div class="dashboard">
            <div class="header">
                <h1>Detalhes do Funcionário</h1>
                <a href="index.php" class="btn">Voltar</a>
            </div>
            
            <div style="padding: 20px;">
                <div class="funcionario-card" style="max-width: 600px;">
                    <h2><?= htmlspecialchars($funcionario['nome']) ?></h2>
                    <p><strong>Cargo:</strong> <?= htmlspecialchars($funcionario['cargo']) ?></p>
                    <p><strong>Data de Cadastro:</strong> <?= date('d/m/Y H:i', strtotime($funcionario['created_at'])) ?></p>
                    <p><strong>Última Atualização:</strong> <?= date('d/m/Y H:i', strtotime($funcionario['updated_at'])) ?></p>
                    
                    <?php if ($funcionario['certificado_pdf']): ?>
                        <p><strong>Certificado:</strong> 
                            <a href="/uploads/pdf/<?= $funcionario['certificado_pdf'] ?>" target="_blank" class="btn btn-view" style="margin-left: 10px;">
                                Baixar PDF
                            </a>
                        </p>
                    <?php endif; ?>
                    
                    <?php if ($funcionario['qrcode']): ?>
                        <div style="margin-top: 20px;">
                            <strong>QR Code:</strong><br>
                            <img src="/static/qrcode/<?= $funcionario['qrcode'] ?>" alt="QR Code" style="margin: 10px 0;">
                            <br>
                            <a href="/public/public_detalhe_funcionario.php?id=<?= $funcionario['id'] ?>" target="_blank" class="btn btn-view">
                                Ver Página Pública
                            </a>
                        </div>
                    <?php endif; ?>
                    
                    <div style="margin-top: 20px;">
                        <a href="editar_funcionario.php?id=<?= $funcionario['id'] ?>" class="btn btn-edit">Editar</a>
                        <a href="excluir_funcionario.php?id=<?= $funcionario['id'] ?>" class="btn btn-delete" 
                           onclick="return confirm('Tem certeza que deseja excluir este funcionário?')">Excluir</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>