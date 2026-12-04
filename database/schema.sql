-- SGCP - Esquema do banco MySQL (criado automaticamente na primeira execução)
-- Sem chaves estrangeiras de propósito: o sistema não barra o usuário (modo livre).

CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  login VARCHAR(60), nome VARCHAR(120), perfil VARCHAR(30), senha VARCHAR(120)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS concursos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  empresa VARCHAR(160), edital VARCHAR(30), data_publicacao DATE,
  taxa DECIMAL(10,2), inscricao_inicio DATE, inscricao_fim DATE, pct_conjunto DECIMAL(5,2)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS cargos (
  id INT AUTO_INCREMENT PRIMARY KEY, concurso_id INT, nome VARCHAR(120)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS localidades (
  id INT AUTO_INCREMENT PRIMARY KEY, cargo_id INT, uf VARCHAR(2), municipio VARCHAR(100),
  vagas INT, vagas_pcd INT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS provas (
  id INT AUTO_INCREMENT PRIMARY KEY, cargo_id INT, codigo VARCHAR(10), tipo VARCHAR(20),
  area VARCHAR(120), q_ini INT, q_fim INT, pontos_questao DECIMAL(6,2), peso DECIMAL(6,2),
  carater VARCHAR(20), data_prova DATE, pct_min DECIMAL(5,2), ordem_desempate INT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS candidatos (
  id INT AUTO_INCREMENT PRIMARY KEY, concurso_id INT, inscricao VARCHAR(20), nome VARCHAR(160),
  cpf VARCHAR(20), nascimento DATE, sexo VARCHAR(12), email VARCHAR(120), telefone VARCHAR(30),
  logradouro VARCHAR(160), numero VARCHAR(20), complemento VARCHAR(60), bairro VARCHAR(80),
  cep VARCHAR(12), cidade VARCHAR(80), uf VARCHAR(2), cargo_id INT, localidade_id INT,
  pcd TINYINT, deficiencia VARCHAR(120), criado_em VARCHAR(19)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS locais_prova (
  id INT AUTO_INCREMENT PRIMARY KEY, prova_id INT, localidade_id INT, local_nome VARCHAR(160),
  endereco VARCHAR(200), sala VARCHAR(30), capacidade INT, horario VARCHAR(16)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS alocacoes (
  id INT AUTO_INCREMENT PRIMARY KEY, prova_id INT, candidato_id INT, local_id INT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS aplicacoes (
  id INT AUTO_INCREMENT PRIMARY KEY, prova_id INT, candidato_id INT, situacao VARCHAR(10), respostas VARCHAR(255)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS gabarito_oficial (
  id INT AUTO_INCREMENT PRIMARY KEY, prova_id INT, questao INT, alternativa VARCHAR(1), anulada TINYINT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS notas (
  id INT AUTO_INCREMENT PRIMARY KEY, prova_id INT, candidato_id INT, nota DECIMAL(5,2)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS resultados (
  id INT AUTO_INCREMENT PRIMARY KEY, candidato_id INT, cargo_id INT, nota_ponderada DECIMAL(10,2),
  pct_conjunto DECIMAL(6,2), situacao VARCHAR(20), motivo TEXT, detalhes TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS recursos (
  id INT AUTO_INCREMENT PRIMARY KEY, candidato_id INT, prova_id INT, questao INT,
  situacao VARCHAR(20), nova_alternativa VARCHAR(1), criado_em VARCHAR(19)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS pagamentos (
  id INT AUTO_INCREMENT PRIMARY KEY, concurso_id INT, banco VARCHAR(60), data_pagamento DATE,
  quantidade INT, valor_unitario DECIMAL(10,2)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS auditoria (
  id INT AUTO_INCREMENT PRIMARY KEY, usuario VARCHAR(60), acao VARCHAR(80),
  anterior TEXT, novo TEXT, quando VARCHAR(19)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS casos_teste (
  id INT AUTO_INCREMENT PRIMARY KEY, codigo VARCHAR(10), uc VARCHAR(6), titulo VARCHAR(160),
  status VARCHAR(20), obs VARCHAR(255)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
