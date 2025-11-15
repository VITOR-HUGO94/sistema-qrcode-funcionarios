Sistema de Gerenciamento de Funcionários 👥
Um sistema web moderno e elegante para gerenciamento completo de funcionários, com geração de certificados em PDF e QR Codes para verificação.

✨ Características Principais
🎨 Interface Moderna
Design Glassmorphism com efeitos de blur e transparência

Gradientes suaves e animações CSS profissionais

Totalmente responsivo para desktop e mobile

Dark/Light mode pronto através de variáveis CSS

⚡ Funcionalidades Avançadas
Dashboard interativo com estatísticas em tempo real

Busca inteligente com debounce e filtros avançados

Geração de certificados em PDF para funcionários

Sistema de QR Codes para verificação rápida

Upload e preview de imagens

Modal integrado para visualização de PDFs

🔒 Segurança e Acessibilidade
Sistema de autenticação seguro com sessões

Proteção contra SQL Injection com prepared statements

Validação de formulários client-side e server-side

Atributos ARIA para acessibilidade

Feedback visual para todas as ações

🛠️ Tecnologias Utilizadas
Backend: PHP 7.4+, MySQL

Frontend: HTML5, CSS3 (Grid & Flexbox), JavaScript Vanilla

Estilo: CSS Moderno com variáveis e Glassmorphism

Ícones: Font Awesome 6.4.0

Fontes: Google Fonts (Inter)

PDF: Geração dinâmica de certificados

📦 Estrutura do Projeto
text
sistema-funcionarios/
├── admin/
│   ├── index.php              # Dashboard principal
│   ├── cadastrar_funcionario.php
│   ├── editar_funcionario.php
│   ├── detalhe_funcionario.php
│   └── excluir_funcionario.php
├── includes/
│   ├── auth.php              # Sistema de autenticação
│   ├── db.php                # Conexão com banco de dados
│   └── (outros includes)
├── static/
│   ├── css/
│   │   └── style.css         # Estilos consolidados
│   └── js/
│       └── script.js         # JavaScript modular
├── login.php
├── logout.php
└── README.md
🚀 Instalação Rápida
Clone o repositório

bash
git clone https://github.com/seu-usuario/sistema-funcionarios.git
Configure o banco de dados

sql
CREATE DATABASE sistema_funcionarios;
USE sistema_funcionarios;

CREATE TABLE administradores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE funcionarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    cargo VARCHAR(100) NOT NULL,
    departamento VARCHAR(100),
    data_admissao DATE,
    certificado_pdf VARCHAR(255),
    qrcode VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
Configure as credenciais no arquivo includes/db.php

Acesse o sistema

URL: http://localhost/sistema-funcionarios/login.php

Credenciais padrão: admin / 123456

🎯 Funcionalidades Detalhadas
Dashboard Inteligente
Estatísticas em tempo real com animações

Filtros dinâmicos por certificado e QR Code

Busca em tempo real com debounce

Cards interativos com hover effects

Gestão de Funcionários
CRUD completo (Criar, Ler, Atualizar, Deletar)

Upload de imagens com preview

Geração automática de certificados PDF

Criação de QR Codes para verificação

Sistema de Login
Interface moderna com efeitos glassmorphism

Validação em tempo real

Toggle de visibilidade de senha

Feedback visual durante o login

🔧 Customização
Cores e Tema
Edite as variáveis CSS no arquivo style.css:

css
:root {
    --primary: #667eea;
    --secondary: #764ba2;
    --accent: #28a745;
    /* Personalize conforme necessidade */
}
Configurações do Banco
Modifique includes/db.php:

php
$host = 'localhost';
$dbname = 'sistema_funcionarios';
$username = 'seu_usuario';
$password = 'sua_senha';
📱 Responsividade
O sistema é totalmente responsivo com breakpoints para:

Desktop (1200px+)

Tablet (768px - 1199px)

Mobile (< 768px)

🐛 Solução de Problemas
Problemas Comuns
Erro de conexão com banco: Verifique credenciais no db.php

Página em branco: Ative display_errors no PHP para debugging

Upload não funciona: Verifique permissões de pasta e php.ini

Logs e Debug
php
// Para debugging, adicione no início dos arquivos PHP:
error_reporting(E_ALL);
ini_set('display_errors', 1);




👨‍💻 Desenvolvido por
Vitor

GitHub: VITOR-HUGO94

🎉 Status do Projeto
✅ Funcionalidades Implementadas

Sistema de autenticação

CRUD de funcionários

Dashboard interativo

Geração de PDF

Sistema de QR Codes

Design responsivo

Busca e filtros

🔜 Próximas Funcionalidades

Exportação em Excel

Backup automático

Notificações por email

API REST

Modo escuro toggle

⭐ Se este projeto foi útil, deixe uma estrela no repositório!