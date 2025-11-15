<?php
include '../includes/db.php';

$id = $_GET['id'] ?? null;
$funcionario = null;

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM funcionarios WHERE id = ?");
    $stmt->execute([$id]);
    $funcionario = $stmt->fetch();
}

// Gerar iniciais para o avatar
$iniciais = '';
if ($funcionario && !empty($funcionario['nome'])) {
    $nomes = explode(' ', $funcionario['nome']);
    $iniciais = strtoupper(substr($nomes[0], 0, 1) . (isset($nomes[1]) ? substr($nomes[1], 0, 1) : ''));
}

$titulo = $funcionario ? htmlspecialchars($funcionario['nome']) : 'Funcionário Não Encontrado';
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titulo ?></title>
    <link rel="stylesheet" href="/static/css/public.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <?php if ($funcionario): ?>
    <div class="public-profile funcionario-card">
        <!-- Cabeçalho com Avatar -->
        <div class="profile-header">
            <div class="avatar">
                <?= $iniciais ?>
            </div>
            <h1><?= htmlspecialchars($funcionario['nome']) ?></h1>
            <div class="cargo"><?= htmlspecialchars($funcionario['cargo']) ?></div>
            
            <?php if ($funcionario['qrcode']): ?>
            <div class="qr-code">
                <img src="/static/qrcode/<?= $funcionario['qrcode'] ?>" alt="QR Code do Funcionário">
                <div class="qr-info">
                    <small>Escaneie para acessar este perfil</small>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Conteúdo Principal -->
        <div class="profile-content">
            <!-- Cards de Informações -->
            <div class="info-row">
                <div class="info-card">
                    <small>Data de Admissão</small>
                    <strong><?= date('d/m/Y', strtotime($funcionario['created_at'])) ?></strong>
                </div>
                <div class="info-card">
                    <small>Status</small>
                    <strong>Ativo</strong>
                </div>
                <div class="info-card">
                    <small>ID</small>
                    <strong>#<?= $funcionario['id'] ?></strong>
                </div>
            </div>

            <!-- Seção do Certificado -->
            <div class="certificado-section">
                <div class="certificado-info">
                    <h3>📄 Certificado Digital</h3>
                    <p class="certificado-nome">
                        <?php if ($funcionario['certificado_pdf']): ?>
                            Certificado verificado e disponível para download
                        <?php else: ?>
                            Nenhum certificado disponível no momento
                        <?php endif; ?>
                    </p>
                    
                    <?php if ($funcionario['certificado_pdf']): 
                        $pdfUrl = "/uploads/pdf/" . rawurlencode($funcionario['certificado_pdf']);
                    ?>
                    <div class="certificado-actions">
                        <button class="btn btn--primary" data-open-pdf="<?= $pdfUrl ?>">
                            👁️ Visualizar Certificado
                        </button>
                        <a href="<?= $pdfUrl ?>" download class="btn btn--success">
                            📥 Baixar PDF
                        </a>
                        <button class="btn btn--ghost certificado-link" data-pdf="<?= $pdfUrl ?>">
                            🔗 Copiar Link
                        </button>
                    </div>
                    <?php endif; ?>
                </div>

                <?php if ($funcionario['certificado_pdf']): ?>
                <div class="certificado-preview">
                    <div class="preview-placeholder">
                        <div class="pdf-icon">📄</div>
                        <iframe src="<?= $pdfUrl ?>#toolbar=0&navpanes=0&view=FitH" title="Preview do Certificado (<?= htmlspecialchars($pdfFile) ?>)"></iframe>
                        <p>Pré-visualização do Certificado</p>
                        <small>Clique em "Visualizar" para ver o documento completo</small>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Informações Adicionais -->
            <div class="info-adicional">
                <p>💼 <strong>Informações Profissionais</strong></p>
                <p>Este é o perfil público de <?= htmlspecialchars($funcionario['nome']) ?>. 
                <?php if ($funcionario['certificado_pdf']): ?>
                    O certificado digital está disponível para verificação e download.
                <?php else: ?>
                    O certificado digital estará disponível em breve.
                <?php endif; ?>
                </p>
            </div>
        </div>
    </div>
    <?php else: ?>
    <div class="public-profile">
        <div class="profile-content">
            <div style="text-align: center; padding: 60px 20px;">
                <div style="font-size: 48px; margin-bottom: 20px;">😕</div>
                <h2>Funcionário não encontrado</h2>
                <p>O ID do funcionário não existe ou foi removido do sistema.</p>
                <a href="/" class="btn btn--primary" style="margin-top: 20px;">Voltar ao Início</a>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Modal para PDF -->
    <div class="modal" id="pdfModal">
        <div class="modal-content">
            <div class="modal-header">
                <h4>Visualizador de Certificado</h4>
                <button class="btn btn--ghost modal-close">✕ Fechar</button>
            </div>
            <div class="modal-body">
                <iframe src="" title="Visualização do Certificado"></iframe>
            </div>
        </div>
    </div>

    <script src="/static/js/script.js"></script>
</body>
</html>