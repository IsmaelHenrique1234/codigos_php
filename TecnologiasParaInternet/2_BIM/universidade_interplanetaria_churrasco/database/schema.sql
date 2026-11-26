CREATE DATABASE IF NOT EXISTS universidade_interplanetaria_churrasco
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE universidade_interplanetaria_churrasco;

CREATE TABLE IF NOT EXISTS planetas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    sistema VARCHAR(100) NOT NULL,
    classe VARCHAR(80) NOT NULL,
    capacidade_visitantes INT UNSIGNED NOT NULL,
    descricao VARCHAR(500) NULL,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uk_planeta_sistema (nome, sistema)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS cadetes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    curso VARCHAR(100) NOT NULL,
    status VARCHAR(30) NOT NULL,
    planeta_id INT UNSIGNED NOT NULL,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uk_cadete_email (email),
    KEY idx_cadetes_planeta (planeta_id),
    CONSTRAINT fk_cadetes_planetas
        FOREIGN KEY (planeta_id)
        REFERENCES planetas (id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT IGNORE INTO planetas (nome, sistema, classe, capacidade_visitantes, descricao) VALUES
    ('Braseon', 'Sistema Fumaça', 'Mundo-churrascaria', 5000, 'Planeta vulcânico com carvão mineral aromático.'),
    ('Costelaris', 'Nebulosa do Sal Grosso', 'Lua defumada', 1800, 'Lua de baixa gravidade, ideal para costelas que assam lentamente.'),
    ('Farofax', 'Cinturão Crocante', 'Colônia cerealista', 7300, 'Produz farofa dourada exportada para toda a galáxia.'),
    ('Picanha Prime', 'Galáxia Bovina', 'Reserva gastronômica', 4200, 'Sede do maior festival de cortes nobres do quadrante.'),
    ('Vinagreta IX', 'Sistema Tempero', 'Estação orbital', 2400, 'Estação científica dedicada a molhos e acompanhamentos.'),
    ('Linguiçara', 'Constelação da Brasa', 'Mundo-festival', 9100, 'Recebe festivais solares durante todas as estações.'),
    ('Queijolux', 'Via Láctea', 'Planeta laticínio', 3600, 'Especialista em queijos grelhados de origem interestelar.');

INSERT IGNORE INTO cadetes (nome, email, curso, status, planeta_id) VALUES
    ('Ayla Carvão', 'ayla.carvao@uic.edu', 'Astrobrasa', 'Ativo', 1),
    ('Breno Espeto', 'breno.espeto@uic.edu', 'Engenharia de Grelhas Quânticas', 'Em missão', 2),
    ('Cora Fumaça', 'cora.fumaca@uic.edu', 'Gastronomia de Nebulosas', 'Ativo', 3),
    ('Dante Braseiro', 'dante.braseiro@uic.edu', 'Gestão de Festivais Solares', 'Em intercâmbio', 4),
    ('Elara Sal', 'elara.sal@uic.edu', 'Astrobrasa', 'Ativo', 5),
    ('Félix Grelha', 'felix.grelha@uic.edu', 'Engenharia de Grelhas Quânticas', 'Ativo', 6),
    ('Gaia Marinada', 'gaia.marinada@uic.edu', 'Gastronomia de Nebulosas', 'Em missão', 7),
    ('Hugo Cupim', 'hugo.cupim@uic.edu', 'Gestão de Festivais Solares', 'Ativo', 1),
    ('Íris Defumada', 'iris.defumada@uic.edu', 'Astrobrasa', 'Em intercâmbio', 2),
    ('Joca Fogo', 'joca.fogo@uic.edu', 'Engenharia de Grelhas Quânticas', 'Ativo', 3);
