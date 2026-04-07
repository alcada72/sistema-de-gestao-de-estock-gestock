# EstoqueGest — Sistema de Gestão de Estoque

Sistema completo de controle de estoque desenvolvido em **PHP 8+ puro** (sem frameworks),
com MySQL, Bootstrap 5 e uma interface dark moderna.

---

## 🗂️ Estrutura de Pastas

```
gestock/
├── index.php               ← Front Controller / Roteador
├── .htaccess               ← Proteções Apache
├── database.sql            ← Script de criação do banco
│
├── config/
│   ├── app.php             ← Constantes, helpers globais, sessão
│   └── database.php        ← Conexão PDO (singleton)
│
├── controllers/
│   ├── AuthController.php
│   ├── DashboardController.php
│   ├── ProdutoController.php
│   └── EstoqueController.php
│
├── models/
│   ├── Usuario.php
│   ├── Produto.php
│   └── Movimentacao.php
│
├── views/
│   ├── 404.php
│   ├── dashboard.php
│   ├── layouts/
│   │   ├── header.php
│   │   └── footer.php
│   ├── auth/
│   │   ├── login.php
│   │   └── register.php
│   ├── products/
│   │   ├── index.php
│   │   ├── form.php
│   │   └── categorias.php
│   └── stock/
│       ├── index.php       ← Histórico de movimentações
│       ├── form.php        ← Nova movimentação
│       ├── consulta.php    ← Consultar estoque (cards)
│       └── relatorios.php
│
└── assets/
    ├── css/style.css
    └── js/app.js
```

---

## ⚙️ Instalação no XAMPP (passo a passo)

### 1. Pré-requisitos
- XAMPP instalado com **Apache** e **MySQL** em execução
- PHP 8.0 ou superior (incluído no XAMPP moderno)

### 2. Copiar os arquivos
Coloque a pasta `gestock/` dentro do diretório raiz do XAMPP:

- **Windows:** `C:\xampp\htdocs\estoque\`
- **Linux/Mac:** `/opt/lampp/htdocs/estoque/`

### 3. Criar o banco de dados
1. Abra o navegador e acesse: `http://localhost/phpmyadmin`
2. Clique em **"Novo"** (New) no painel esquerdo
3. Crie um banco chamado `estoque_db` (ou use a importação abaixo)
4. Clique na aba **"Importar"**
5. Selecione o arquivo `estoque/database.sql`
6. Clique em **"Executar"**

> O script cria todas as tabelas, índices e dados iniciais automaticamente.

### 4. Configurar a conexão (se necessário)
Abra o arquivo `config/database.php` e ajuste se seu MySQL usar senha:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'estoque_db');
define('DB_USER', 'root');
define('DB_PASS', '');        // ← insira a senha do MySQL se houver
```

### 5. Ajustar a URL base (se necessário)
Em `config/app.php`, verifique a constante:

```php
define('BASE_URL', 'http://localhost/gestock');
```

Se sua instalação usa porta diferente (ex.: 8080):
```php
define('BASE_URL', 'http://localhost:8080/gestok');
```

### 6. Acessar o sistema
Abra no navegador: **http://localhost/gestock**

---

## 🔐 Credenciais padrão

| Campo  | Valor             |
|--------|-------------------|
| E-mail | admin@estoque.com |
| Senha  | admin123          |
| Perfil | Administrador     |

> ⚠️ **Importante:** Altere a senha do administrador após o primeiro acesso!

---

## ✨ Funcionalidades

### Autenticação
- Login com e-mail e senha (bcrypt)
- Cadastro de novos usuários
- Proteção de todas as páginas por sessão
- Perfis: **admin** e **comum**
- Proteção CSRF em todos os formulários POST
- Regeneração de session ID no login

### Produtos
- Cadastro com nome, categoria, preço, quantidade e estoque mínimo
- Listagem com busca por nome/descrição e filtro por categoria
- Edição e exclusão (soft delete)
- Indicador visual de nível de estoque por barras coloridas
- Alerta automático de estoque baixo

### Categorias
- Cadastro e listagem de categorias
- Criação restrita a administradores

### Movimentações de Estoque
- Registro de **entradas** (compras, devoluções, ajustes)
- Registro de **saídas** (vendas, perdas, transferências)
- Validação atômica: impede estoque negativo
- Histórico completo com filtros por produto, tipo e data

### Consulta de Estoque
- Visualização em cards com nível de estoque visual
- Busca por nome e filtro por categoria
- Paginação

### Relatórios
- Produtos com estoque abaixo do mínimo
- Histórico de movimentações
- Exportação para **CSV** (com BOM UTF-8 para Excel)
  - Todas as movimentações
  - Somente entradas
  - Somente saídas
  - Mês atual

### Dashboard
- Total de produtos cadastrados
- Total de entradas e saídas (acumulado)
- Total de usuários
- Últimas 8 movimentações
- Produtos com estoque baixo
- Ações rápidas

---

## 🗃️ Estrutura do Banco de Dados

### `usuarios`
| Campo         | Tipo           | Descrição                  |
|---------------|----------------|----------------------------|
| id            | INT PK AUTO    | Identificador              |
| nome          | VARCHAR(100)   | Nome completo              |
| email         | VARCHAR(150) UQ| E-mail (único)             |
| senha         | VARCHAR(255)   | Hash bcrypt                |
| perfil        | ENUM           | admin / comum              |
| ativo         | TINYINT        | 1=ativo, 0=inativo         |
| criado_em     | DATETIME       | Data de criação            |

### `categorias`
| Campo     | Tipo         | Descrição         |
|-----------|--------------|-------------------|
| id        | INT PK AUTO  | Identificador     |
| nome      | VARCHAR(80)  | Nome (único)      |
| descricao | TEXT         | Descrição         |

### `produtos`
| Campo          | Tipo          | Descrição                    |
|----------------|---------------|------------------------------|
| id             | INT PK AUTO   | Identificador                |
| categoria_id   | INT FK        | → categorias.id              |
| nome           | VARCHAR(150)  | Nome do produto              |
| descricao      | TEXT          | Descrição opcional           |
| preco          | DECIMAL(10,2) | Preço unitário               |
| quantidade     | INT           | Quantidade atual em estoque  |
| estoque_minimo | INT           | Limiar de alerta baixo       |
| ativo          | TINYINT       | Soft delete                  |

### `movimentacoes`
| Campo      | Tipo                  | Descrição                  |
|------------|-----------------------|----------------------------|
| id         | INT PK AUTO           | Identificador              |
| produto_id | INT FK                | → produtos.id              |
| usuario_id | INT FK                | → usuarios.id              |
| tipo       | ENUM(entrada, saida)  | Tipo da movimentação       |
| quantidade | INT                   | Quantidade movimentada     |
| observacao | TEXT                  | Observação livre           |
| criado_em  | DATETIME              | Data/hora do registro      |

---

## 🔒 Segurança implementada

- Senhas com **bcrypt** (PASSWORD_BCRYPT)
- **Prepared statements** PDO em todas as queries
- Proteção **CSRF** em todos os formulários POST
- **Session regeneration** no login
- **Soft delete** (produtos não são apagados fisicamente)
- Sanitização de inputs com `htmlspecialchars` e `strip_tags`
- Acesso direto a pastas bloqueado via `.htaccess`
- Validação de estoque em **transação atômica** (BEGIN/COMMIT)

---

## 🚀 Tecnologias utilizadas

| Camada     | Tecnologia                        |
|------------|-----------------------------------|
| Backend    | PHP 8+ puro (sem frameworks)      |
| Banco      | MySQL 5.7+ / MariaDB              |
| ORM        | PDO nativo                        |
| Frontend   | HTML5, CSS3, JavaScript vanilla   |
| UI         | Bootstrap 5.3 + Bootstrap Icons   |
| Tipografia | DM Sans + DM Mono (Google Fonts)  |

---

## ❓ Problemas comuns

**Erro de conexão com o banco:**
- Verifique se o MySQL está rodando no XAMPP
- Confirme usuário/senha em `config/database.php`

**Página em branco ou erro 500:**
- Habilite `display_errors` no `php.ini` do XAMPP para ver o erro
- Verifique se o banco foi importado corretamente

**CSS/JS não carrega:**
- Confirme que `BASE_URL` em `config/app.php` está correto
- Verifique o caminho: `http://localhost/estoque/assets/css/style.css`

**mod_rewrite não funciona:**
- Certifique-se que `AllowOverride All` está habilitado no `httpd.conf` do Apache
