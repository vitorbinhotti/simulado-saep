CREATE DATABASE simulado_saep;
USE simulado_saep;

CREATE TABLE professores (
id INT PRIMARY KEY AUTO_INCREMENT,
nome VARCHAR(120) NOT NULL,
senha VARCHAR(120) NOT NULL
);

CREATE TABLE turmas (
id INT PRIMARY KEY AUTO_INCREMENT,
nome VARCHAR(120) NOT NULL,
id_professor INT,
FOREIGN KEY (id_professor) REFERENCES professores(id)
);

CREATE TABLE atividades (
id INT PRIMARY KEY AUTO_INCREMENT,
nome VARCHAR(120) NOT NULL,
descricao TEXT NOT NULL,
id_turma INT,
FOREIGN KEY (id_turma) REFERENCES turmas(id)
);

INSERT INTO professores (nome, senha) VALUES ('professor1', 'senha123');
INSERT INTO turmas (nome, id_professor) VALUES ('Turma A', 1);
INSERT INTO atividades (nome, descricao, id_turma) VALUES ('Atividade 1', 'Descrição da Atividade 1', 1);
