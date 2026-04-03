CREATE DATABASE IF NOT EXISTS empresa_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Cria o usuário que o PHP usará para conectar
CREATE USER IF NOT EXISTS 'teste'@'%' IDENTIFIED BY 'teste123';
GRANT ALL PRIVILEGES ON empresa_db.* TO 'teste'@'%';
FLUSH PRIVILEGES;

USE empresa_db;

-- Tabela de Cargos
CREATE TABLE IF NOT EXISTS cargos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    salario_base DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de Funcionários
CREATE TABLE IF NOT EXISTS funcionarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    cpf VARCHAR(14) NOT NULL UNIQUE,
    data_nascimento DATE NOT NULL,
    telefone VARCHAR(20),
    email VARCHAR(150),
    endereco VARCHAR(255),
    cargo_id INT NOT NULL,
    salario DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    data_admissao DATE NOT NULL,
    ativo TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (cargo_id) REFERENCES cargos(id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dados iniciais de exemplo
INSERT INTO cargos (nome, descricao, salario_base) VALUES
('Analista de Qualidade', 'Responsável por garantir a qualidade dos processos e produtos', 4500.00),
('Engenheiro de Produção', 'Planejamento e controle da produção industrial', 7200.00),
('Técnico de Segurança', 'Atua na prevenção de acidentes e segurança do trabalho', 3800.00),
('Gerente de Projetos', 'Coordena equipes e gerencia projetos estratégicos', 9500.00),
('Assistente Administrativo', 'Suporte administrativo e organização documental', 2200.00);

INSERT INTO funcionarios (nome, cpf, data_nascimento, telefone, email, endereco, cargo_id, salario, data_admissao) VALUES
('Maria Silva Santos', '529.982.247-25', '1990-05-15', '(21) 99876-5432', 'maria.silva@email.com', 'Rua das Flores, 123 - Centro, RJ', 1, 4500.00, '2023-01-10'),
('João Pedro Oliveira', '453.178.287-91', '1985-11-22', '(21) 98765-4321', 'joao.oliveira@email.com', 'Av. Brasil, 456 - Copacabana, RJ', 2, 7500.00, '2022-06-01'),
('Ana Beatriz Costa', '393.251.648-40', '1992-08-03', '(21) 97654-3210', 'ana.costa@email.com', 'Rua do Sol, 789 - Botafogo, RJ', 4, 9800.00, '2021-03-15');
