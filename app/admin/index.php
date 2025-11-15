<?php
include '../includes/auth.php';
redirectIfNotLoggedIn();

include '../includes/db.php';

// Busca com filtro
$search = $_GET['search'] ?? '';
$filter = $_GET['filter'] ?? 'all';

$sql = "SELECT * FROM funcionarios WHERE 1=1";
$params = [];

if (!empty($search)) {
    $sql .= " AND (nome LIKE ? OR cargo LIKE ?)";
    $searchTerm = "%$search%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}

if ($filter === 'with_certificate') {
    $sql .= " AND certificado_pdf IS NOT NULL AND certificado_pdf != ''";
} elseif ($filter === 'without_certificate') {
    $sql .= " AND (certificado_pdf IS NULL OR certificado_pdf = '')";
} elseif ($filter === 'with_qrcode') {
    $sql .= " AND qrcode IS NOT NULL AND qrcode != ''";
} elseif ($filter === 'without_qrcode') {
    $sql .= " AND (qrcode IS NULL OR qrcode = '')";
}

$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$funcionarios = $stmt->fetchAll();

// Estatísticas para o dashboard
$total_funcionarios = count($funcionarios);
$com_certificado = 0;
$com_qrcode = 0;

foreach ($funcionarios as $func) {
    if (!empty($func['certificado_pdf'])) $com_certificado++;
    if (!empty($func['qrcode'])) $com_qrcode++;
}

$completude = $total_funcionarios > 0 ? round(($com_certificado / $total_funcionarios) * 100) : 0;
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistema de Funcionários</title>
    <link rel="stylesheet" href="/static/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

</head>
<body>
    <div class="dashboard">
        <div class="container">
            <!-- Cabeçalho -->
            <div class="dashboard-header">
                <div class="header-title">
                    <h1>👥 Gerenciar Funcionários</h1>
                    <p>Painel administrativo completo para gerenciamento de colaboradores</p>
                </div>
                <div class="header-actions">
                    <a href="cadastrar_funcionario.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i>
                        Novo Funcionário
                    </a>
                    <a href="../logout.php" class="btn btn-logout">
                        <i class="fas fa-sign-out-alt"></i>
                        Sair
                    </a>
                </div>
            </div>
            
            <!-- Estatísticas -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number counter"><?= $total_funcionarios ?></div>
                    <div class="stat-label">Total de Funcionários</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number counter"><?= $com_certificado ?></div>
                    <div class="stat-label">Com Certificado</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number counter"><?= $com_qrcode ?></div>
                    <div class="stat-label">Com QR Code</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number counter"><?= $completude ?>%</div>
                    <div class="stat-label">Taxa de Completude</div>
                </div>
            </div>

            <!-- Controles de Busca e Filtro -->
            <div class="controls">
                <form method="GET" class="search-box" id="searchForm">
                    <i class="fas fa-search"></i>
                    <input type="text" 
                           name="search" 
                           placeholder="Buscar por nome ou cargo..." 
                           value="<?= htmlspecialchars($search) ?>"
                           id="searchInput">
                </form>
                
                <select name="filter" class="filter-select" onchange="this.form.submit()" form="searchForm">
                    <option value="all" <?= $filter === 'all' ? 'selected' : '' ?>>Todos os Funcionários</option>
                    <option value="with_certificate" <?= $filter === 'with_certificate' ? 'selected' : '' ?>>Com Certificado</option>
                    <option value="without_certificate" <?= $filter === 'without_certificate' ? 'selected' : '' ?>>Sem Certificado</option>
                    <option value="with_qrcode" <?= $filter === 'with_qrcode' ? 'selected' : '' ?>>Com QR Code</option>
                    <option value="without_qrcode" <?= $filter === 'without_qrcode' ? 'selected' : '' ?>>Sem QR Code</option>
                </select>

                <?php if (!empty($search) || $filter !== 'all'): ?>
                    <a href="index.php" class="btn" style="background: #e5e7eb; color: #374151;">
                        <i class="fas fa-times"></i>
                        Limpar Filtros
                    </a>
                <?php endif; ?>
            </div>

            <!-- Grid de Funcionários -->
            <div class="funcionarios-grid">
                <?php if (empty($funcionarios)): ?>
                    <div class="empty-state">
                        <div class="icon">👥</div>
                        <h3>Nenhum funcionário encontrado</h3>
                        <p><?= (!empty($search) || $filter !== 'all') ? 'Tente ajustar os filtros de busca.' : 'Comece adicionando o primeiro funcionário ao sistema.' ?></p>
                        <a href="cadastrar_funcionario.php" class="btn btn-primary">
                            <i class="fas fa-plus"></i>
                            Cadastrar Primeiro Funcionário
                        </a>
                    </div>
                <?php else: ?>
                    <?php foreach ($funcionarios as $func): ?>
                    <div class="funcionario-card">
                        <h3><?= htmlspecialchars($func['nome']) ?></h3>
                        <p>
                            <strong><i class="fas fa-briefcase"></i> Cargo:</strong>
                            <span><?= htmlspecialchars($func['cargo']) ?></span>
                        </p>
                        <?php if (!empty($func['departamento'])): ?>
                        <p>
                            <strong><i class="fas fa-building"></i> Departamento:</strong>
                            <span><?= htmlspecialchars($func['departamento']) ?></span>
                        </p>
                        <?php endif; ?>
                        <p>
                            <strong><i class="fas fa-calendar-plus"></i> Cadastrado em:</strong>
                            <span><?= date('d/m/Y', strtotime($func['created_at'])) ?></span>
                        </p>
                        <p>
                            <strong><i class="fas fa-clock"></i> Atualizado em:</strong>
                            <span><?= date('d/m/Y H:i', strtotime($func['updated_at'])) ?></span>
                        </p>
                        
                        <div class="status-badges">
                            <?php if ($func['certificado_pdf']): ?>
                                <span class="badge badge-certificado">
                                    <i class="fas fa-file-pdf"></i> Certificado
                                </span>
                            <?php else: ?>
                                <span class="badge badge-empty">
                                    <i class="fas fa-times"></i> Sem Certificado
                                </span>
                            <?php endif; ?>
                            
                            <?php if ($func['qrcode']): ?>
                                <span class="badge badge-qrcode">
                                    <i class="fas fa-qrcode"></i> QR Code
                                </span>
                            <?php else: ?>
                                <span class="badge badge-empty">
                                    <i class="fas fa-times"></i> Sem QR Code
                                </span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="actions">
                            <a href="detalhe_funcionario.php?id=<?= $func['id'] ?>" class="btn btn-view">
                                <i class="fas fa-eye"></i> Ver
                            </a>
                            <a href="editar_funcionario.php?id=<?= $func['id'] ?>" class="btn btn-edit">
                                <i class="fas fa-edit"></i> Editar
                            </a>
                            <a href="excluir_funcionario.php?id=<?= $func['id'] ?>" class="btn btn-delete" 
                               onclick="return confirm('Tem certeza que deseja excluir <?= htmlspecialchars(addslashes($func['nome'])) ?>?')">
                                <i class="fas fa-trash"></i> Excluir
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // Busca em tempo real com debounce
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const searchForm = document.getElementById('searchForm');
            let searchTimeout;

            // Adiciona animação escalonada para os cards
            const cards = document.querySelectorAll('.funcionario-card');
            cards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
            });

            // Busca automática após digitar
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    searchForm.submit();
                }, 500);
            });

            // Contadores animados
            const counters = document.querySelectorAll('.counter');
            counters.forEach(counter => {
                const target = parseInt(counter.textContent);
                let current = 0;
                const increment = target / 60;
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        counter.textContent = target;
                        clearInterval(timer);
                    } else {
                        counter.textContent = Math.floor(current);
                    }
                }, 30);
            });
        });
    </script>
</body>
</html>