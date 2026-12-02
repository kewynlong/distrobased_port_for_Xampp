CREATE DATABASE IF NOT EXISTS meusite CHARACTER SET utf8mb4;
USE meusite;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    data_lancamento DATE NOT NULL,
    gerenciador_sistemas VARCHAR(50) NOT NULL,
    ambiente_desktop VARCHAR(100) NOT NULL,
    arquiteturas VARCHAR(100) NOT NULL,
    recomendacao_uso TEXT NOT NULL,
    requisitos_hardware ENUM('Retro','Fraco','Padrão','Pesado') NOT NULL,
    nivel_dificuldade ENUM('Iniciante','Intermediário','Avançado') NOT NULL
);

INSERT IGNORE INTO usuarios
(
    login,
    senha,
    data_lancamento,
    gerenciador_sistemas,
    ambiente_desktop,
    arquiteturas,
    recomendacao_uso,
    requisitos_hardware,
    nivel_dificuldade
)
VALUES
(
    'debian',
    '123456',
    '1993-09-15',
    'apt',
    'GNOME',
    'x86_64, ARM64',
    'Servidores, desktops e usuários iniciantes',
    'Padrão',
    'Iniciante'
);
