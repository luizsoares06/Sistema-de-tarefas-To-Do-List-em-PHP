-- banco.sql — Script para criar o banco de dados e tabelas

CREATE DATABASE IF NOT EXISTS tarefas DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci;
USE tarefas;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS tarefas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    descricao TEXT,
    status ENUM('pendente', 'concluida') DEFAULT 'pendente',
    usuario_id INT NOT NULL,
    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- Usuário de teste: usuario="admin", senha=MD5("123456")
INSERT INTO usuarios (usuario, senha)
VALUES ('admin', MD5('123456'))
ON DUPLICATE KEY UPDATE senha = MD5('123456');
