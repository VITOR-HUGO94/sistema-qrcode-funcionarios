<?php
include '../includes/auth.php';
redirectIfNotLoggedIn();

include '../includes/db.php';
include '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $nome = $_POST['nome'];
        $cargo = $_POST['cargo'];
        
        $certificado_pdf = null;
        if (isset($_FILES['certificado']) && $_FILES['certificado']['error'] == 0) {
            $certificado_pdf = uploadPDF($_FILES['certificado']);
        }

        $stmt = $pdo->prepare("INSERT INTO funcionarios (nome, cargo, certificado_pdf) VALUES (?, ?, ?)");
        $stmt->execute([$nome, $cargo, $certificado_pdf]);
        
        $id_funcionario = $pdo->lastInsertId();
        $qrcode = gerarQRCode($id_funcionario, $nome);
        
        $stmt = $pdo->prepare("UPDATE funcionarios SET qrcode = ? WHERE id = ?");
        $stmt->execute([$qrcode, $id_funcionario]);
        
        header('Location: index.php');
        exit;
        
    } catch (Exception $e) {
        $erro = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Funcionário</title>
    <link rel="stylesheet" href="/static/css/style.css">
</head>
<body>
    <div class="container">
        <div class="dashboard">
            <div class="header">
                <h1>Cadastrar Funcionário</h1>
                <a href="index.php" class="btn">Voltar</a>
            </div>
            
            <div style="padding: 20px;">
                <?php if (isset($erro)): ?>
                    <div style="color: red; margin-bottom: 15px;"><?= $erro ?></div>
                <?php endif; ?>
                
                <form method="post" enctype="multipart/form-data" style="max-width: 500px;">
                    <div class="form-group">
                        <label for="nome">Nome:</label>
                        <input type="text" id="nome" name="nome" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="cargo">Cargo:</label>
                        <input type="text" id="cargo" name="cargo" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="certificado">Certificado (PDF):</label>
                        <input type="file" id="certificado" name="certificado" accept=".pdf">
                    </div>
                    
                    <button type="submit" class="btn">Cadastrar</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>