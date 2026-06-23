-- Schema do banco passivo (compatível com TiDB Cloud / MySQL)
-- Execute no console SQL do TiDB Cloud ou via cliente MySQL

CREATE DATABASE IF NOT EXISTS passivo
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;

USE passivo;

CREATE TABLE IF NOT EXISTS alunos (
  id INT NOT NULL AUTO_INCREMENT,
  nome VARCHAR(100) DEFAULT NULL,
  data_nascimento DATE DEFAULT NULL,
  numero_passivo INT DEFAULT NULL,
  caixa INT DEFAULT NULL,
  matricula VARCHAR(50) DEFAULT NULL,
  PRIMARY KEY (id)
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS usuario (
  id INT NOT NULL AUTO_INCREMENT,
  nome VARCHAR(100) DEFAULT NULL,
  usuario VARCHAR(50) NOT NULL,
  senha VARCHAR(255) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY usuario (usuario)
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS app_sequences (
  nome VARCHAR(50) NOT NULL,
  valor_atual BIGINT NOT NULL,
  PRIMARY KEY (nome)
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Usuário padrão (altere a senha após o primeiro acesso)
INSERT INTO usuario (nome, usuario, senha)
VALUES ('cef411', 'cef411', 'cef411')
ON DUPLICATE KEY UPDATE nome = VALUES(nome);
