-- ============================================================
-- Sistema de Gestão de Estoque - GeStock
-- Script de criação do banco de dados e tabelas
-- ============================================================

CREATE DATABASE IF NOT EXISTS estoque_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE estoque_db;

-- ============================================================
-- Tabela: usuarios
-- ============================================================
CREATE TABLE usuarios (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome            VARCHAR(100)        NOT NULL,
    email           VARCHAR(150)        NOT NULL UNIQUE,
    telefone        VARCHAR(20)         NULL,
    senha           VARCHAR(255)        NOT NULL,
    perfil          ENUM('admin','comum') NOT NULL DEFAULT 'comum',
    ativo           TINYINT(1)          NOT NULL DEFAULT 1,
    criado_em       DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em   DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE INDEX idx_usuarios_email ON usuarios(email);
CREATE INDEX idx_usuarios_telefone ON usuarios(telefone);

-- ============================================================
-- Tabela: categorias
-- ============================================================
CREATE TABLE categorias (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome        VARCHAR(80)  NOT NULL UNIQUE,
    descricao   TEXT,
    criado_em   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- Tabela: fornecedores
-- ============================================================
CREATE TABLE fornecedores (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome        VARCHAR(150) NOT NULL,
    contato     VARCHAR(100),
    email       VARCHAR(150),
    telefone    VARCHAR(20),
    ativo       TINYINT(1)   NOT NULL DEFAULT 1,
    criado_em   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- Tabela: produtos
-- ============================================================
CREATE TABLE produtos (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    categoria_id    INT UNSIGNED         NOT NULL,
    fornecedor_id   INT UNSIGNED         NULL,
    nome            VARCHAR(150)         NOT NULL,
    descricao       TEXT,
    preco           DECIMAL(10,2)        NOT NULL DEFAULT 0.00,
    quantidade      INT                  NOT NULL DEFAULT 0,
    estoque_minimo  INT                  NOT NULL DEFAULT 5,
    ativo           TINYINT(1)           NOT NULL DEFAULT 1,
    criado_em       DATETIME             NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em   DATETIME             NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_produto_categoria 
        FOREIGN KEY (categoria_id)
        REFERENCES categorias(id)
        ON DELETE RESTRICT ON UPDATE CASCADE,

    CONSTRAINT fk_produto_fornecedor
        FOREIGN KEY (fornecedor_id)
        REFERENCES fornecedores(id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE INDEX idx_produtos_categoria ON produtos(categoria_id);
CREATE INDEX idx_produtos_nome      ON produtos(nome);

-- ============================================================
-- Tabela: vendas
-- ============================================================
CREATE TABLE vendas (
    id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    data      DATETIME DEFAULT CURRENT_TIMESTAMP,
    total     DECIMAL(10,2)
);
-- ============================================================
-- Tabela: venda_itens
-- ============================================================
CREATE TABLE venda_itens (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    venda_id       INT UNSIGNED NOT NULL,
    produto_id     INT UNSIGNED NOT NULL,
    quantidade     INT NOT NULL,
    preco          DECIMAL(10,2) NOT NULL,

    FOREIGN KEY (venda_id) REFERENCES vendas(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    FOREIGN KEY (produto_id) REFERENCES produtos(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
);

CREATE INDEX idx_venda_itens_venda ON venda_itens(venda_id);
CREATE INDEX idx_venda_itens_produto ON venda_itens(produto_id);

-- ============================================================
-- Tabela: movimentacoes
-- ============================================================
CREATE TABLE movimentacoes (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    produto_id      INT UNSIGNED                  NOT NULL,
    usuario_id      INT UNSIGNED                  NOT NULL,
    tipo            ENUM('entrada','saida')       NOT NULL,
    quantidade      INT                           NOT NULL,
    valor_unitario  DECIMAL(10,2)                 NULL,
    observacao      TEXT,
    criado_em       DATETIME                      NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_mov_produto  
        FOREIGN KEY (produto_id)
        REFERENCES produtos(id)
        ON DELETE RESTRICT ON UPDATE CASCADE,

    CONSTRAINT fk_mov_usuario  
        FOREIGN KEY (usuario_id)
        REFERENCES usuarios(id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE INDEX idx_mov_produto ON movimentacoes(produto_id);
CREATE INDEX idx_mov_usuario ON movimentacoes(usuario_id);
CREATE INDEX idx_mov_tipo    ON movimentacoes(tipo);
CREATE INDEX idx_mov_data    ON movimentacoes(criado_em);

-- ============================================================
-- DADOS INICIAIS
-- ============================================================

-- ⚠️ Gere esse hash no PHP com password_hash("admin123")
INSERT INTO usuarios (nome, email, telefone, senha, perfil) VALUES
('Administrador', 'admin@gestock.com', '(+244) 9234499499', '$2y$10$gqdplKJF0yaG1Z1w2U6sce4PINf1saiSrUG2LTxSlLy9pLys28CJq', 'admin'),
('Abelha Maia', 'abelha@gestock.com', '(+244) 9234499499', '$2y$10$gqdplKJF0yaG1Z1w2U6sce4PINf1saiSrUG2LTxSlLy9pLys28CJq', 'comum');

-- Categorias
INSERT INTO categorias (nome, descricao) VALUES
('Eletrônicos', 'Produtos eletrônicos em geral'),
('Informática', 'Equipamentos de informática'),
('Escritório',  'Material de escritório'),
('Ferramentas', 'Ferramentas diversas'),
('Outros',      'Sem categoria específica');

-- Fornecedores
INSERT INTO fornecedores (nome, contato, email, telefone) VALUES
('Fornecedor Geral', 'João', 'fornecedor@email.com', '(+244) 9234499499');

-- Produtos (CORRIGIDO)
INSERT INTO produtos 
(categoria_id, fornecedor_id, nome, descricao, preco, quantidade, estoque_minimo) 
VALUES
(1, 1, 'Monitor 24"',        'Monitor LED Full HD', 22500.00, 90, 15),
(1, 1, 'Teclado Wireless',   'Teclado sem fio', 149.90, 8, 5),
(2, 1, 'Mouse USB',          'Mouse óptico', 4700.90, 20, 5),
(2, 1, 'Cabo HDMI 2m',       'Cabo HDMI 4K', 9000.50, 4, 5),
(3, 1, 'Resma A4',           'Papel A4 500 folhas', 2988.00, 30, 10),
(3, 1, 'Caneta Azul Cx',     'Caixa com 50 canetas', 3495.00, 6, 5),
(4, 1, 'Chave de Fenda',     'Phillips nº2', 400.90, 12, 5),
(5, 1, 'Pendrive 32GB',      'USB 3.0', 5500.00, 2, 5);
