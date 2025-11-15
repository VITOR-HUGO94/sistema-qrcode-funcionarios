<?php
include '../includes/auth.php';
redirectIfNotLoggedIn();

include '../includes/db.php';
include '../includes/functions.php';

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

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $nome = $_POST['nome'];
        $cargo = $_POST['cargo'];
        
        $certificado_pdf = $funcionario['certificado_pdf'];
        if (isset($_FILES['certificado']) && $_FILES['certificado']['error'] == 0) {
            // Remove o arquivo antigo se existir
            if ($certificado_pdf) {
                $old_file = "/var/www/html/uploads/pdf/" . $certificado_pdf;
                if (file_exists($old_file)) {
                    unlink($old_file);
                }
            }
            $certificado_pdf = uploadPDF($_FILES['certificado']);
        }

        $stmt = $pdo->prepare("UPDATE funcionarios SET nome = ?, cargo = ?, certificado_pdf = ? WHERE id = ?");
        $stmt->execute([$nome, $cargo, $certificado_pdf, $id]);
        
        // Se o nome mudou, atualiza o QR Code
        if ($funcionario['nome'] !== $nome) {
            $qrcode = gerarQRCode($id, $nome);
            $stmt = $pdo->prepare("UPDATE funcionarios SET qrcode = ? WHERE id = ?");
            $stmt->execute([$qrcode, $id]);
        }
        
        header('Location: detalhe_funcionario.php?id=' . $id);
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
    <title>Editar Funcionário</title>
    <link rel="stylesheet" href="/static/css/style.css">
</head>
<body>
    <div class="container">
        <div class="dashboard">
            <div class="header">
                <h1>Editar Funcionário</h1>
                <a href="detalhe_funcionario.php?id=<?= $id ?>" class="btn">Voltar</a>
            </div>
            
            <div style="padding: 20px;">
                <?php if (isset($erro)): ?>
                    <div style="color: red; margin-bottom: 15px;"><?= $erro ?></div>
                <?php endif; ?>
                
                <form method="post" enctype="multipart/form-data" style="max-width: 500px;">
                    <div class="form-group">
                        <label for="nome">Nome:</label>
                        <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($funcionario['nome']) ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="cargo">Cargo:</label>
                        <input type="text" id="cargo" name="cargo" value="<?= htmlspecialchars($funcionario['cargo']) ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="certificado">Certificado (PDF):</label>
                        <input type="file" id="certificado" name="certificado" accept=".pdf">
                        <?php if ($funcionario['certificado_pdf']): ?>
                            <p style="margin-top: 5px; color: #666;">
                                Arquivo atual: <a href="/uploads/pdf/<?= $funcionario['certificado_pdf'] ?>" target="_blank"><?= $funcionario['certificado_pdf'] ?></a>
                            </p>
                        <?php endif; ?>
                    </div>
                    
                    <button type="submit" class="btn">Atualizar</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>