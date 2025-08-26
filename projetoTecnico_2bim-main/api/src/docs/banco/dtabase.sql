-- Criação do banco de dados
CREATE DATABASE IF NOT EXISTS projeto_web CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE projeto_web;

-- Tabela de alunos
CREATE TABLE IF NOT EXISTS alunos (
    idAluno INT AUTO_INCREMENT PRIMARY KEY,
    nomeAluno VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabela de professores
CREATE TABLE IF NOT EXISTS professores (
    idProfessor INT AUTO_INCREMENT PRIMARY KEY,
    nomeProfessor VARCHAR(255) NOT NULL,
    valeAlimentacao DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabela de disciplinas
CREATE TABLE IF NOT EXISTS disciplinas (
    idDisciplina INT AUTO_INCREMENT PRIMARY KEY,
    nomeDisciplina VARCHAR(255) NOT NULL,
    media DECIMAL(3,1) NOT NULL DEFAULT 0.0,
    idProfessor INT NOT NULL,
    idAluno INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (idProfessor) REFERENCES professores(idProfessor) ON DELETE CASCADE,
    FOREIGN KEY (idAluno) REFERENCES alunos(idAluno) ON DELETE CASCADE
);

-- Índices para melhor performance
CREATE INDEX idx_alunos_nome ON alunos(nomeAluno);
CREATE INDEX idx_professores_nome ON professores(nomeProfessor);
CREATE INDEX idx_disciplinas_nome ON disciplinas(nomeDisciplina);
CREATE INDEX idx_disciplinas_professor ON disciplinas(idProfessor);
CREATE INDEX idx_disciplinas_aluno ON disciplinas(idAluno);

-- Dados de exemplo (opcional)
INSERT INTO alunos (nomeAluno) VALUES 
('João Silva'),
('Maria Santos'),
('Pedro Oliveira'),
('Ana Costa'),
('Carlos Ferreira');

INSERT INTO professores (nomeProfessor, valeAlimentacao) VALUES 
('Prof. José Lima', 1500.00),
('Prof. Maria Silva', 1800.00),
('Prof. Carlos Santos', 1200.00),
('Prof. Ana Oliveira', 2000.00),
('Prof. Pedro Costa', 1600.00);

INSERT INTO disciplinas (nomeDisciplina, media, idProfessor, idAluno) VALUES 
('Matemática', 8.5, 1, 1),
('Português', 7.8, 2, 1),
('História', 9.0, 3, 2),
('Geografia', 8.2, 4, 2),
('Física', 7.5, 5, 3),
('Química', 8.8, 1, 3),
('Biologia', 9.2, 2, 4),
('Inglês', 8.0, 3, 4),
('Educação Física', 9.5, 4, 5),
('Arte', 8.7, 5, 5);
