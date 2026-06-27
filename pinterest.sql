-- =============================================================
--  PROJETO FISICO  -  Sistema de Descoberta Visual (Pinterest)
--  Autor: Rick Bortolotti Souza  -  Curso: Sistemas para Internet
--  SGBD: MySQL 8.x   |   Engine: InnoDB   |   Charset: utf8mb4
-- =============================================================

DROP DATABASE IF EXISTS pinterest;
CREATE DATABASE pinterest
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;
USE pinterest;

-- -------------------------------------------------------------
--  ENTIDADE: usuario
-- -------------------------------------------------------------
CREATE TABLE usuario (
  id_usuario     INT AUTO_INCREMENT PRIMARY KEY,
  nome           VARCHAR(100) NOT NULL,
  username       VARCHAR(50)  NOT NULL UNIQUE,
  email          VARCHAR(150) NOT NULL UNIQUE,
  senha          VARCHAR(255) NOT NULL,
  bio            VARCHAR(300),
  foto_perfil    VARCHAR(255),
  data_cadastro  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -------------------------------------------------------------
--  ENTIDADE: categoria
-- -------------------------------------------------------------
CREATE TABLE categoria (
  id_categoria   INT AUTO_INCREMENT PRIMARY KEY,
  nome           VARCHAR(60)  NOT NULL UNIQUE,
  descricao      VARCHAR(200)
) ENGINE=InnoDB;

-- -------------------------------------------------------------
--  ENTIDADE: board (quadro / pasta de pins)
-- -------------------------------------------------------------
CREATE TABLE board (
  id_board       INT AUTO_INCREMENT PRIMARY KEY,
  id_usuario     INT          NOT NULL,
  nome           VARCHAR(100) NOT NULL,
  descricao      VARCHAR(300),
  privado        TINYINT(1)   NOT NULL DEFAULT 0,
  data_criacao   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_board_usuario
    FOREIGN KEY (id_usuario) REFERENCES usuario (id_usuario)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- -------------------------------------------------------------
--  ENTIDADE: pin (imagem publicada)
-- -------------------------------------------------------------
CREATE TABLE pin (
  id_pin           INT AUTO_INCREMENT PRIMARY KEY,
  id_usuario       INT          NOT NULL,
  titulo           VARCHAR(150) NOT NULL,
  descricao        VARCHAR(500),
  url_imagem       VARCHAR(255) NOT NULL,
  link_origem      VARCHAR(255),
  data_publicacao  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_pin_usuario
    FOREIGN KEY (id_usuario) REFERENCES usuario (id_usuario)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- -------------------------------------------------------------
--  ASSOCIATIVA: pin_board  (N:M  pin x board)
-- -------------------------------------------------------------
CREATE TABLE pin_board (
  id_pin       INT NOT NULL,
  id_board     INT NOT NULL,
  data_salvo   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_pin, id_board),
  CONSTRAINT fk_pinboard_pin
    FOREIGN KEY (id_pin) REFERENCES pin (id_pin)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_pinboard_board
    FOREIGN KEY (id_board) REFERENCES board (id_board)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- -------------------------------------------------------------
--  ASSOCIATIVA: pin_categoria  (N:M  pin x categoria)
-- -------------------------------------------------------------
CREATE TABLE pin_categoria (
  id_pin        INT NOT NULL,
  id_categoria  INT NOT NULL,
  PRIMARY KEY (id_pin, id_categoria),
  CONSTRAINT fk_pincat_pin
    FOREIGN KEY (id_pin) REFERENCES pin (id_pin)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_pincat_categoria
    FOREIGN KEY (id_categoria) REFERENCES categoria (id_categoria)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- -------------------------------------------------------------
--  ASSOCIATIVA: curtida  (N:M  usuario x pin)
-- -------------------------------------------------------------
CREATE TABLE curtida (
  id_usuario    INT NOT NULL,
  id_pin        INT NOT NULL,
  data_curtida  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_usuario, id_pin),
  CONSTRAINT fk_curtida_usuario
    FOREIGN KEY (id_usuario) REFERENCES usuario (id_usuario)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_curtida_pin
    FOREIGN KEY (id_pin) REFERENCES pin (id_pin)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- -------------------------------------------------------------
--  ENTIDADE: comentario  (1:N usuario, 1:N pin)
-- -------------------------------------------------------------
CREATE TABLE comentario (
  id_comentario    INT AUTO_INCREMENT PRIMARY KEY,
  id_usuario       INT NOT NULL,
  id_pin           INT NOT NULL,
  texto            VARCHAR(500) NOT NULL,
  data_comentario  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_coment_usuario
    FOREIGN KEY (id_usuario) REFERENCES usuario (id_usuario)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_coment_pin
    FOREIGN KEY (id_pin) REFERENCES pin (id_pin)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- -------------------------------------------------------------
--  ASSOCIATIVA: seguidor  (auto-relacionamento N:M de usuario)
-- -------------------------------------------------------------
CREATE TABLE seguidor (
  id_seguidor   INT NOT NULL,   -- usuario que segue
  id_seguido    INT NOT NULL,   -- usuario que e seguido
  data_seguiu   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_seguidor, id_seguido),
  CONSTRAINT fk_seg_seguidor
    FOREIGN KEY (id_seguidor) REFERENCES usuario (id_usuario)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_seg_seguido
    FOREIGN KEY (id_seguido) REFERENCES usuario (id_usuario)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT chk_seguir_diferente CHECK (id_seguidor <> id_seguido)
) ENGINE=InnoDB;

-- =============================================================
--  POPULACAO DAS TABELAS (dados de exemplo)
-- =============================================================

INSERT INTO usuario (nome, username, email, senha, bio, foto_perfil) VALUES
('Rick Bortolotti',  'rick.b',       'rick@email.com',    '$2y$10$abc...',                                                     'Designer e fa de fotografia',  'rick.jpg'),
('Ana Souza',        'ana.souza',    'ana@email.com',     '$2y$10$abc...',                                                     'Amo decoracao e DIY',          'ana.jpg'),
('Bruno Lima',       'bruno.lima',   'bruno@email.com',   '$2y$10$abc...',                                                     'Viagens e gastronomia',        'bruno.jpg'),
('Carla Mendes',     'carla.m',      'carla@email.com',   '$2y$10$abc...',                                                     'Moda e estilo de vida',        'carla.jpg'),
('Diego Rocha',      'diego.r',      'diego@email.com',   '$2y$10$abc...',                                                     'Tecnologia e games',           'diego.jpg'),
('Maurício Passeto', 'maurício.bd',  'mauricio@email.com','$2y$10$KN5djVwZS8DWWd9D6i61ke80FrcVuO6rTsNgzRQtWBYN42DTBwpBG',    NULL,                           NULL);

INSERT INTO categoria (nome, descricao) VALUES
('Decoracao',   'Ideias de decoracao e interiores'),
('Viagem',      'Destinos e inspiracoes de viagem'),
('Gastronomia', 'Receitas e pratos'),
('Moda',        'Roupas, looks e tendencias'),
('Tecnologia',  'Gadgets, setups e novidades'),
('Fotografia',  'Tecnicas e referencias visuais');

INSERT INTO board (id_usuario, nome, descricao, privado) VALUES
(1, 'Inspiracao Fotografica', 'Referencias de luz e composicao', 0),
(1, 'Setup Home Office',      'Ideias para o escritorio',        0),
(2, 'Minha Casa dos Sonhos',  'Decoracao de ambientes',          0),
(2, 'Projetos DIY',           'Faca voce mesmo',                 1),
(3, 'Bucket List de Viagens', 'Lugares para conhecer',           0),
(4, 'Looks de Inverno',       'Inspiracoes de moda',             0);

INSERT INTO pin (id_usuario, titulo, descricao, url_imagem, link_origem) VALUES
(1, 'Por do sol na praia',  'Foto em hora dourada',             'https://img.magnific.com/fotos-gratis/ao-por-do-sol-na-praia-tropical-e-no-mar-com-coqueiro_74190-1075.jpg?semt=ais_hybrid&w=740&q=80',                                                                                                                                       'https://exemplo.com/1'),
(2, 'Sala escandinava',     'Tons neutros e madeira clara',     'https://www.datocms-assets.com/29255/1751036906-capa-dicas-decoracao-escandinva.jpg',                                                                                                                                                                                         'https://exemplo.com/2'),
(2, 'Estante de paletes',   'Projeto DIY de fim de semana',     'https://cdn.awsli.com.br/600x1000/3/3181/produto/249127276/img_0151-z6j74bhx52.jpeg',                                                                                                                                                                                        NULL),
(3, 'Praias da Tailandia',  'Aguas cristalinas',                'https://blog.venturas.com.br/wp-content/uploads/2018/04/169771-praias-na-tailandia-conheca-os-destinos-imperdiveis.jpg',                                                                                                                                                     'https://exemplo.com/4'),
(3, 'Massa caseira',        'Receita de nhoque',                'https://www.divvino.com.br/blog/wp-content/uploads/2025/08/receita-de-massa-caseira-guia.jpg',                                                                                                                                                                                'https://exemplo.com/5'),
(4, 'Look casaco bege',     'Combinacao monocromatica',         'https://static.stealthelook.com.br/wp-content/uploads/2025/04/IMG_3225.webp',                                                                                                                                                                                                 NULL),
(5, 'Setup gamer RGB',      'Mesa com iluminacao led',          'https://preview.redd.it/my-new-rgb-gaming-setup-pc-build-in-next-pic-v0-gzj06z2fpip71.jpg?width=1080&crop=smart&auto=webp&s=808caff3a70c66910eb1c06ec5f9463f8fa8cc69',                                                                                                        'https://exemplo.com/7'),
(1, 'Cachorro',             NULL,                               'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQB6U38E_AnJ1-vP26V1zobaThA6HleTqywqICf1FqDDYwzqbQIwsFDRp9EvwHnXpoSiusolAxCv9etUDcuppxm77-xwOKaq3bc_iQZfA&s=10',                                                                                                     NULL),
(6, 'Banco de dados',       NULL,                               'https://paulohcc.com/wp-content/uploads/2018/09/Banco_de_dados.jpg',                                                                                                                                                                                                          NULL),
(1, 'Porsche 911',          NULL,                               'https://cdn.motor1.com/images/mgl/VzBONl/s1/2026-porsche-911-turbo-s-hybrid.jpg',                                                                                                                                                                                             NULL);

-- pin x board
INSERT INTO pin_board (id_pin, id_board) VALUES
(1, 1),  -- por do sol -> Inspiracao Fotografica
(7, 2),  -- setup gamer -> Setup Home Office
(2, 3),  -- sala escandinava -> Minha Casa dos Sonhos
(3, 3),  -- estante -> Minha Casa dos Sonhos
(3, 4),  -- estante -> Projetos DIY
(4, 5),  -- tailandia -> Bucket List
(6, 6);  -- look bege -> Looks de Inverno

-- pin x categoria
INSERT INTO pin_categoria (id_pin, id_categoria) VALUES
(1, 6),  -- por do sol -> Fotografia
(2, 1),  -- sala -> Decoracao
(3, 1),  -- estante -> Decoracao
(4, 2),  -- tailandia -> Viagem
(5, 3),  -- nhoque -> Gastronomia
(6, 4),  -- look -> Moda
(7, 5);  -- setup -> Tecnologia

-- curtidas
INSERT INTO curtida (id_usuario, id_pin) VALUES
(2, 1), (3, 1), (1, 2), (4, 2), (1, 4), (5, 7), (3, 6);

-- comentarios
INSERT INTO comentario (id_usuario, id_pin, texto) VALUES
(2, 1, 'Que foto linda, amei a luz!'),
(3, 1, 'Perfeita para inspiracao.'),
(1, 2, 'Esse estilo combina demais.'),
(5, 7, 'Setup limpo, curti o RGB.');

-- seguidores (quem segue -> quem e seguido)
INSERT INTO seguidor (id_seguidor, id_seguido) VALUES
(1, 2), (1, 3), (2, 1), (3, 1), (4, 2), (5, 1);
