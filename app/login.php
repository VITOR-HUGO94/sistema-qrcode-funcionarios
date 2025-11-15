<?php
session_start();
include 'includes/db.php';

// Debug: Mostrar erros (remova em produção)
error_reporting(E_ALL);
ini_set('display_errors', 1);

$erro = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = trim($_POST['usuario']);
    $senha = trim($_POST['senha']);

    try {
        $stmt = $pdo->prepare("SELECT * FROM administradores WHERE usuario = ?");
        $stmt->execute([$usuario]);
        $admin = $stmt->fetch();

        if ($admin) {
            // Verifica senha com password_hash
            if (password_verify($senha, $admin['senha'])) {
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_usuario'] = $admin['usuario'];
                header('Location: admin/index.php');
                exit;
            } 
            // Fallback para MD5 (se houver senhas antigas)
            elseif (md5($senha) === $admin['senha']) {
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_usuario'] = $admin['usuario'];
                header('Location: admin/index.php');
                exit;
            } else {
                $erro = "Senha incorreta!";
            }
        } else {
            $erro = "Usuário não encontrado!";
        }
    } catch (PDOException $e) {
        $erro = "Erro no sistema: " . $e->getMessage();
    }
}

$title = 'Login - Sistema de Funcionários';
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link rel="stylesheet" href="/static/css/style.css">
</head>
<body>
    <div class="login-container">
        <form method="post" class="login-form">
            <h2>Login Administrativo</h2>
            
            <?php if ($erro): ?>
                <div class="alert-error" role="alert">
                    <?= htmlspecialchars($erro) ?>
                </div>
            <?php endif; ?>
            
            <div class="form-group">
                <label for="usuario">Usuário:</label>
                <input type="text" id="usuario" name="usuario" required 
                       value="<?= isset($_POST['usuario']) ? htmlspecialchars($_POST['usuario']) : '' ?>">
            </div>
            
            <div class="form-group">
                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" required>
            </div>
            
            <button type="submit" class="btn">
                Entrar
            </button>

            <!-- Credenciais de exemplo (remova em produção) -->

        </form>
    </div>
    
    <script src="/static/js/script.js"></script>
</body>
</html>