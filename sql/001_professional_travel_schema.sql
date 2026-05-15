CREATE DATABASE IF NOT EXISTS crud_passagens
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE crud_passagens;

CREATE TABLE IF NOT EXISTS tb_persons (
  idperson INT AUTO_INCREMENT PRIMARY KEY,
  person VARCHAR(160) NOT NULL,
  email VARCHAR(160) NOT NULL,
  nrphone VARCHAR(30) NULL,
  cpf VARCHAR(14) NULL,
  dtregister TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_tb_persons_email (email),
  UNIQUE KEY uq_tb_persons_cpf (cpf)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS tb_users (
  iduser INT AUTO_INCREMENT PRIMARY KEY,
  idperson INT NOT NULL,
  login VARCHAR(160) NOT NULL,
  password VARCHAR(255) NOT NULL,
  inadmin TINYINT(1) NOT NULL DEFAULT 0,
  tipo_usuario ENUM('Administrador','Financeiro','Consultor','Operador','Supervisor') NOT NULL DEFAULT 'Operador',
  status ENUM('Ativo','Inativo','Bloqueado') NOT NULL DEFAULT 'Ativo',
  failed_attempts INT NOT NULL DEFAULT 0,
  locked_until DATETIME NULL,
  last_login DATETIME NULL,
  dtregister TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_tb_users_login (login),
  KEY idx_tb_users_idperson (idperson),
  CONSTRAINT fk_tb_users_persons FOREIGN KEY (idperson) REFERENCES tb_persons (idperson) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE OR REPLACE VIEW users AS
SELECT
  u.iduser AS id,
  u.iduser,
  p.idperson,
  p.person AS nome,
  p.email,
  p.cpf,
  u.login,
  u.inadmin,
  u.tipo_usuario,
  u.status,
  u.last_login,
  u.dtregister
FROM tb_users u
JOIN tb_persons p ON p.idperson = u.idperson;

CREATE TABLE IF NOT EXISTS tb_userspasswordsrecoveries (
  idrecovery INT AUTO_INCREMENT PRIMARY KEY,
  iduser INT NOT NULL,
  desip VARCHAR(45) NOT NULL,
  dtrecovery DATETIME NULL,
  dtregister TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  KEY idx_recovery_user (iduser),
  CONSTRAINT fk_recovery_user FOREIGN KEY (iduser) REFERENCES tb_users (iduser) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS logs (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  iduser INT NULL,
  modulo VARCHAR(80) NOT NULL,
  acao VARCHAR(120) NOT NULL,
  payload JSON NULL,
  ip VARCHAR(45) NULL,
  user_agent VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  KEY idx_logs_user (iduser),
  KEY idx_logs_modulo (modulo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS empresas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  razao_social VARCHAR(180) NOT NULL,
  nome_fantasia VARCHAR(180) NULL,
  cnpj VARCHAR(18) NULL,
  codigo_empresa VARCHAR(30) NULL,
  orgao VARCHAR(160) NULL,
  contrato VARCHAR(80) NULL,
  responsavel VARCHAR(160) NULL,
  telefone VARCHAR(30) NULL,
  email VARCHAR(160) NULL,
  endereco VARCHAR(220) NULL,
  cidade VARCHAR(120) NULL,
  uf CHAR(2) NULL,
  numero_os VARCHAR(60) NULL,
  status_os VARCHAR(80) NULL,
  consultor VARCHAR(160) NULL,
  local_servico VARCHAR(180) NULL,
  centro_custo VARCHAR(120) NULL,
  limite_orcamento DECIMAL(12,2) DEFAULT 0,
  status ENUM('Ativa','Inativa','Suspensa') NOT NULL DEFAULT 'Ativa',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_empresas_cnpj (cnpj),
  KEY idx_empresas_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS passageiros (
  id_passageiros INT AUTO_INCREMENT PRIMARY KEY,
  empresa_id INT NULL,
  orcamento_id INT NULL,
  nome_passageiros VARCHAR(180) NOT NULL,
  cpf VARCHAR(14) NULL,
  rg VARCHAR(30) NULL,
  data_nascimento DATE NULL,
  sexo VARCHAR(30) NULL,
  telefone VARCHAR(30) NULL,
  email VARCHAR(160) NULL,
  cargo VARCHAR(120) NULL,
  assento VARCHAR(20) NULL,
  valor DECIMAL(12,2) DEFAULT 0,
  status ENUM('Ativo','Inativo') NOT NULL DEFAULT 'Ativo',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_passageiros_cpf (cpf),
  KEY idx_passageiros_empresa (empresa_id),
  KEY idx_passageiros_email (email),
  CONSTRAINT fk_passageiros_empresa FOREIGN KEY (empresa_id) REFERENCES empresas (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE OR REPLACE VIEW tb_passageiros AS
SELECT * FROM passageiros;

CREATE TABLE IF NOT EXISTS orcamentos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  empresa_id INT NULL,
  localizador VARCHAR(60) NULL,
  status ENUM('Pendente','Aprovado','Reprovado','Convertido','Vencido') NOT NULL DEFAULT 'Pendente',
  data_emissao DATETIME NULL,
  origem VARCHAR(120) NOT NULL,
  destino VARCHAR(120) NOT NULL,
  duracao VARCHAR(60) NULL,
  escalas VARCHAR(120) NULL,
  bagagem VARCHAR(120) NULL,
  familia VARCHAR(120) NULL,
  classe VARCHAR(80) NULL,
  companhia VARCHAR(120) NULL,
  validade DATETIME NULL,
  tarifa DECIMAL(12,2) NOT NULL DEFAULT 0,
  taxa DECIMAL(12,2) NOT NULL DEFAULT 0,
  tx_embarque DECIMAL(12,2) NOT NULL DEFAULT 0,
  total DECIMAL(12,2) GENERATED ALWAYS AS (tarifa + taxa + tx_embarque) STORED,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  KEY idx_orcamentos_empresa (empresa_id),
  KEY idx_orcamentos_status (status),
  CONSTRAINT fk_orcamentos_empresa FOREIGN KEY (empresa_id) REFERENCES empresas (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS viagens (
  id INT AUTO_INCREMENT PRIMARY KEY,
  empresa_id INT NULL,
  orcamento_id INT NULL,
  consultor_id INT NULL,
  origem VARCHAR(120) NOT NULL,
  destino VARCHAR(120) NOT NULL,
  data_ida DATETIME NULL,
  data_volta DATETIME NULL,
  companhia VARCHAR(120) NULL,
  classe VARCHAR(80) NULL,
  escalas VARCHAR(120) NULL,
  bagagem VARCHAR(120) NULL,
  localizador VARCHAR(80) NULL,
  status ENUM('Solicitacao','Em analise','Aprovada','Emitida','Cancelada','Finalizada') NOT NULL DEFAULT 'Solicitacao',
  valor_total DECIMAL(12,2) NOT NULL DEFAULT 0,
  observacoes TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  KEY idx_viagens_empresa (empresa_id),
  KEY idx_viagens_status (status),
  KEY idx_viagens_data_ida (data_ida),
  CONSTRAINT fk_viagens_empresa FOREIGN KEY (empresa_id) REFERENCES empresas (id) ON DELETE SET NULL,
  CONSTRAINT fk_viagens_orcamento FOREIGN KEY (orcamento_id) REFERENCES orcamentos (id) ON DELETE SET NULL,
  CONSTRAINT fk_viagens_consultor FOREIGN KEY (consultor_id) REFERENCES tb_users (iduser) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS viagem_passageiros (
  viagem_id INT NOT NULL,
  passageiro_id INT NOT NULL,
  assento VARCHAR(20) NULL,
  ticket VARCHAR(80) NULL,
  valor DECIMAL(12,2) DEFAULT 0,
  PRIMARY KEY (viagem_id, passageiro_id),
  CONSTRAINT fk_vp_viagem FOREIGN KEY (viagem_id) REFERENCES viagens (id) ON DELETE CASCADE,
  CONSTRAINT fk_vp_passageiro FOREIGN KEY (passageiro_id) REFERENCES passageiros (id_passageiros) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS emissoes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  viagem_id INT NOT NULL,
  localizador VARCHAR(80) NULL,
  ticket VARCHAR(80) NULL,
  qr_code VARCHAR(255) NULL,
  pdf_path VARCHAR(255) NULL,
  data_emissao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  emitido_por INT NULL,
  CONSTRAINT fk_emissoes_viagem FOREIGN KEY (viagem_id) REFERENCES viagens (id) ON DELETE CASCADE,
  CONSTRAINT fk_emissoes_user FOREIGN KEY (emitido_por) REFERENCES tb_users (iduser) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS financeiro (
  id INT AUTO_INCREMENT PRIMARY KEY,
  empresa_id INT NULL,
  viagem_id INT NULL,
  tipo ENUM('Pagar','Receber','Reembolso','Comissao') NOT NULL,
  centro_custo VARCHAR(120) NULL,
  descricao VARCHAR(220) NOT NULL,
  valor_total DECIMAL(12,2) NOT NULL DEFAULT 0,
  data_vencimento DATE NULL,
  data_pagamento DATE NULL,
  status ENUM('Aberto','Pago','Vencido','Cancelado') NOT NULL DEFAULT 'Aberto',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  KEY idx_financeiro_status (status),
  KEY idx_financeiro_vencimento (data_vencimento),
  CONSTRAINT fk_financeiro_empresa FOREIGN KEY (empresa_id) REFERENCES empresas (id) ON DELETE SET NULL,
  CONSTRAINT fk_financeiro_viagem FOREIGN KEY (viagem_id) REFERENCES viagens (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS reembolsos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  viagem_id INT NULL,
  passageiro_id INT NULL,
  valor DECIMAL(12,2) NOT NULL DEFAULT 0,
  motivo VARCHAR(220) NULL,
  status ENUM('Solicitado','Aprovado','Pago','Negado') NOT NULL DEFAULT 'Solicitado',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_reembolsos_viagem FOREIGN KEY (viagem_id) REFERENCES viagens (id) ON DELETE SET NULL,
  CONSTRAINT fk_reembolsos_passageiro FOREIGN KEY (passageiro_id) REFERENCES passageiros (id_passageiros) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS anexos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  entidade VARCHAR(80) NOT NULL,
  entidade_id INT NOT NULL,
  nome_original VARCHAR(180) NOT NULL,
  path VARCHAR(255) NOT NULL,
  mime_type VARCHAR(120) NULL,
  uploaded_by INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  KEY idx_anexos_entidade (entidade, entidade_id),
  CONSTRAINT fk_anexos_user FOREIGN KEY (uploaded_by) REFERENCES tb_users (iduser) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS configuracoes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  chave VARCHAR(120) NOT NULL,
  valor TEXT NULL,
  tipo VARCHAR(60) NOT NULL DEFAULT 'string',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_configuracoes_chave (chave)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS alertas_operacionais (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(180) NOT NULL,
  tipo VARCHAR(80) NOT NULL,
  data_referencia DATE NULL,
  resolvido TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO tb_persons (idperson, person, email, nrphone, cpf)
VALUES (1, 'Administrador', 'admin@confiancaviagens.local', '00000000000', NULL)
ON DUPLICATE KEY UPDATE person = VALUES(person);

INSERT INTO tb_users (iduser, idperson, login, password, inadmin, tipo_usuario, status)
VALUES (1, 1, 'admin', '$2y$12$BHV9qi7k.ZhgdSEk3FgDPOTMczDl1eeL7gqe8.Y1NTKwEIURNjnaa', 1, 'Administrador', 'Ativo')
ON DUPLICATE KEY UPDATE inadmin = 1, status = 'Ativo';

INSERT INTO configuracoes (chave, valor, tipo)
VALUES
  ('sistema.nome', 'Confianca Viagens', 'string'),
  ('pdf.assinatura', 'Confiança Agência de Viagens', 'string'),
  ('tema.primario', '#0b2447', 'color'),
  ('tema.acento', '#13a76b', 'color')
ON DUPLICATE KEY UPDATE valor = VALUES(valor);

DELIMITER $$

DROP PROCEDURE IF EXISTS sp_users_save $$
CREATE PROCEDURE sp_users_save(
  pperson VARCHAR(160),
  plogin VARCHAR(160),
  ppassword VARCHAR(255),
  pemail VARCHAR(160),
  pnrphone VARCHAR(30),
  pinadmin TINYINT
)
BEGIN
  INSERT INTO tb_persons (person, email, nrphone)
  VALUES (pperson, pemail, pnrphone);

  INSERT INTO tb_users (idperson, login, password, inadmin)
  VALUES (LAST_INSERT_ID(), plogin, ppassword, pinadmin);

  SELECT u.*, p.*, p.person AS desperson, p.email AS desemail, u.login AS deslogin
  FROM tb_users u
  JOIN tb_persons p ON p.idperson = u.idperson
  WHERE u.iduser = LAST_INSERT_ID();
END $$

DROP PROCEDURE IF EXISTS sp_usersupdate_save $$
CREATE PROCEDURE sp_usersupdate_save(
  piduser INT,
  pperson VARCHAR(160),
  plogin VARCHAR(160),
  ppassword VARCHAR(255),
  pemail VARCHAR(160),
  pnrphone VARCHAR(30),
  pinadmin TINYINT
)
BEGIN
  UPDATE tb_persons p
  JOIN tb_users u ON u.idperson = p.idperson
  SET p.person = pperson,
      p.email = pemail,
      p.nrphone = pnrphone,
      u.login = plogin,
      u.password = ppassword,
      u.inadmin = pinadmin
  WHERE u.iduser = piduser;

  SELECT u.*, p.*, p.person AS desperson, p.email AS desemail, u.login AS deslogin
  FROM tb_users u
  JOIN tb_persons p ON p.idperson = u.idperson
  WHERE u.iduser = piduser;
END $$

DROP PROCEDURE IF EXISTS sp_users_delete $$
CREATE PROCEDURE sp_users_delete(piduser INT)
BEGIN
  DELETE FROM tb_users WHERE iduser = piduser;
END $$

DROP PROCEDURE IF EXISTS sp_userspasswordsrecoveries_create $$
CREATE PROCEDURE sp_userspasswordsrecoveries_create(piduser INT, pdesip VARCHAR(45))
BEGIN
  INSERT INTO tb_userspasswordsrecoveries (iduser, desip)
  VALUES (piduser, pdesip);
  SELECT * FROM tb_userspasswordsrecoveries WHERE idrecovery = LAST_INSERT_ID();
END $$

DROP PROCEDURE IF EXISTS sp_consulta_contatos_empresa $$
CREATE PROCEDURE sp_consulta_contatos_empresa()
BEGIN
  SELECT
    id,
    CONCAT(razao_social, IFNULL(CONCAT(' / ', orgao), '')) AS informacoes_gerais,
    CONCAT(IFNULL(numero_os, ''), ' - ', IFNULL(status_os, status)) AS informacoes_os,
    consultor,
    telefone,
    email,
    local_servico
  FROM empresas
  ORDER BY created_at DESC;
END $$

DROP PROCEDURE IF EXISTS sp_salvar_contato_empresa $$
CREATE PROCEDURE sp_salvar_contato_empresa(
  pempresa VARCHAR(180),
  pcodigo_empresa VARCHAR(30),
  porgao VARCHAR(160),
  pcontrato VARCHAR(80),
  puf CHAR(2),
  pnumero_os VARCHAR(60),
  pstatus_os VARCHAR(80),
  pconsultor VARCHAR(160),
  ptelefone VARCHAR(30),
  pemail VARCHAR(160),
  plocal_servico VARCHAR(180)
)
BEGIN
  INSERT INTO empresas (
    razao_social, nome_fantasia, codigo_empresa, orgao, contrato, uf,
    numero_os, status_os, consultor, telefone, email, local_servico, responsavel
  ) VALUES (
    pempresa, pempresa, pcodigo_empresa, porgao, pcontrato, puf,
    pnumero_os, pstatus_os, pconsultor, ptelefone, pemail, plocal_servico, pconsultor
  );

  SELECT * FROM empresas WHERE id = LAST_INSERT_ID();
END $$

DROP PROCEDURE IF EXISTS sp_listar_passageiros $$
CREATE PROCEDURE sp_listar_passageiros()
BEGIN
  SELECT * FROM passageiros ORDER BY nome_passageiros;
END $$

DROP PROCEDURE IF EXISTS sp_salvar_passageiro $$
CREATE PROCEDURE sp_salvar_passageiro(
  pid_passageiros INT,
  porcamento_id INT,
  pnome_passageiros VARCHAR(180),
  passento VARCHAR(20),
  pvalor DECIMAL(12,2),
  ptelefone VARCHAR(30),
  pemail VARCHAR(160)
)
BEGIN
  IF pid_passageiros IS NULL THEN
    INSERT INTO passageiros (orcamento_id, nome_passageiros, assento, valor, telefone, email)
    VALUES (porcamento_id, pnome_passageiros, passento, IFNULL(pvalor, 0), ptelefone, pemail);
    SET pid_passageiros = LAST_INSERT_ID();
  ELSE
    UPDATE passageiros
    SET orcamento_id = porcamento_id,
        nome_passageiros = pnome_passageiros,
        assento = passento,
        valor = IFNULL(pvalor, 0),
        telefone = ptelefone,
        email = pemail
    WHERE id_passageiros = pid_passageiros;
  END IF;

  SELECT * FROM passageiros WHERE id_passageiros = pid_passageiros;
END $$

DROP PROCEDURE IF EXISTS sp_listar_orcamentos $$
CREATE PROCEDURE sp_listar_orcamentos()
BEGIN
  SELECT * FROM orcamentos ORDER BY created_at DESC;
END $$

DROP PROCEDURE IF EXISTS sp_salvar_orcamento $$
CREATE PROCEDURE sp_salvar_orcamento(
  pid INT,
  plocalizador VARCHAR(60),
  pstatus VARCHAR(40),
  pdata_emissao DATETIME,
  porigem VARCHAR(120),
  pdestino VARCHAR(120),
  pduracao VARCHAR(60),
  pescalas VARCHAR(120),
  pbagagem VARCHAR(120),
  pclasse VARCHAR(80),
  ptarifa DECIMAL(12,2),
  ptaxa DECIMAL(12,2),
  ptx_embarque DECIMAL(12,2)
)
BEGIN
  IF pid IS NULL THEN
    INSERT INTO orcamentos (
      localizador, status, data_emissao, origem, destino, duracao,
      escalas, bagagem, classe, tarifa, taxa, tx_embarque
    ) VALUES (
      plocalizador, IFNULL(pstatus, 'Pendente'), pdata_emissao, porigem, pdestino, pduracao,
      pescalas, pbagagem, pclasse, IFNULL(ptarifa, 0), IFNULL(ptaxa, 0), IFNULL(ptx_embarque, 0)
    );
    SET pid = LAST_INSERT_ID();
  ELSE
    UPDATE orcamentos
    SET localizador = plocalizador,
        status = IFNULL(pstatus, 'Pendente'),
        data_emissao = pdata_emissao,
        origem = porigem,
        destino = pdestino,
        duracao = pduracao,
        escalas = pescalas,
        bagagem = pbagagem,
        classe = pclasse,
        tarifa = IFNULL(ptarifa, 0),
        taxa = IFNULL(ptaxa, 0),
        tx_embarque = IFNULL(ptx_embarque, 0)
    WHERE id = pid;
  END IF;

  SELECT * FROM orcamentos WHERE id = pid;
END $$

DELIMITER ;

