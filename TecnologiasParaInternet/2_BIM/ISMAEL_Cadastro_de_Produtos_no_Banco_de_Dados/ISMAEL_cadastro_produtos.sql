CREATE DATABASE IF NOT EXISTS loja_produtos CHARACTER SET utf8mb4;
USE loja_produtos;

CREATE TABLE IF NOT EXISTS produtos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    categoria VARCHAR(100) NOT NULL,
    preco DECIMAL(10, 2) NOT NULL CHECK (preco > 0),
    quantidade INT NOT NULL CHECK (quantidade >= 0)
) CHARACTER SET utf8mb4;
