-- Cria banco e tabelas (produtos + usuarios)
CREATE DATABASE IF NOT EXISTS catalogo_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE catalogo_db;

CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(80) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  fullname VARCHAR(150)
);

CREATE TABLE IF NOT EXISTS produtos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(150) NOT NULL,
  descricao TEXT,
  preco DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  estoque INT NOT NULL DEFAULT 0,
  imagem VARCHAR(255),
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Inserir usuário admin: usuário 'admin' senha '123456'
INSERT INTO usuarios (username, password_hash, fullname) VALUES
('admin', '$2b$12$Pn7OIpTM.tK3If7P3Emt6.TjYXCmf7blhb4geJm0ibdcKVu7mbAPG', 'Administrador');

-- Exemplo de produtos (sem imagens)
INSERT INTO produtos (nome, descricao, preco, estoque) VALUES
('Camiseta básica', 'Camiseta 100% algodão', 39.90, 120),
('Caneca personalizada', 'Caneca cerâmica 300ml', 24.50, 45);
