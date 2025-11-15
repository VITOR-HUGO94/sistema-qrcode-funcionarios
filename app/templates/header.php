<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Sistema de Funcionários' ?></title>
    <link rel="stylesheet" href="/static/css/style.css">
</head>
<body>
    <?php if (isset($show_header) && $show_header): ?>
    <div class="container">
        <div class="dashboard">
            <div class="header">
                <h1><?= $header_title ?? 'Sistema de Funcionários' ?></h1>
                <?php if (isset($header_actions)): ?>
                    <div>
                        <?php foreach ($header_actions as $action): ?>
                            <?= $action ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
    <?php endif; ?>