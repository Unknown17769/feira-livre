-- Sistema de Feira Livre - banco de dados (MySQL / MariaDB)
CREATE DATABASE IF NOT EXISTS feira_livre
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE feira_livre;

DROP TABLE IF EXISTS fotos;
DROP TABLE IF EXISTS produto;
DROP TABLE IF EXISTS tipoproduto;

CREATE TABLE tipoproduto (
  codtipo  INT AUTO_INCREMENT PRIMARY KEY,
  nometipo VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE produto (
  codproduto     INT AUTO_INCREMENT PRIMARY KEY,
  nomeproduto    VARCHAR(150)  NOT NULL,
  quantidade     DECIMAL(10,2) NOT NULL,
  valor          DECIMAL(10,2) NOT NULL,
  datavencimento DATE          NOT NULL,
  codtipofk      INT           NOT NULL,
  CONSTRAINT fk_produto_tipo FOREIGN KEY (codtipofk)
    REFERENCES tipoproduto (codtipo)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE fotos (
  codfoto      INT AUTO_INCREMENT PRIMARY KEY,
  descricao    VARCHAR(255),
  caminhofoto  VARCHAR(255) NOT NULL,
  codprodutofk INT          NOT NULL,
  CONSTRAINT fk_fotos_produto FOREIGN KEY (codprodutofk)
    REFERENCES produto (codproduto)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Dados de exemplo
INSERT INTO tipoproduto (codtipo, nometipo) VALUES
  (1, 'Frutas'), (2, 'Verduras'), (3, 'Laticínios'), (4, 'Legumes');

INSERT INTO produto (nomeproduto, quantidade, valor, datavencimento, codtipofk) VALUES
  ('Banana Nanica (kg)', 35.50, 5.99,  CURDATE() + INTERVAL 5 DAY,  1),
  ('Alface Crespa (un)', 20,    3.50,  CURDATE() - INTERVAL 1 DAY,  2),
  ('Queijo Minas (kg)',  8,     42.90, CURDATE() + INTERVAL 30 DAY, 3),
  ('Cenoura (kg)',       18,    6.49,  CURDATE() + INTERVAL 15 DAY, 4);
