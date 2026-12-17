PRAGMA foreign_keys = ON;

CREATE TABLE categorias (
    id INTEGER PRIMARY KEY,
    nome TEXT NOT NULL UNIQUE,
    resumo TEXT NOT NULL,
    imagem TEXT NOT NULL
);

CREATE TABLE locais (
    id INTEGER PRIMARY KEY,
    nome TEXT NOT NULL,
    zona TEXT NOT NULL,
    morada TEXT
);

CREATE TABLE eventos (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    titulo TEXT NOT NULL,
    categoria_id INTEGER NOT NULL REFERENCES categorias(id),
    subcategoria TEXT,
    descricao TEXT NOT NULL,
    data TEXT NOT NULL,
    hora TEXT NOT NULL,
    local_id INTEGER REFERENCES locais(id),
    local_outro TEXT,
    preco REAL,
    preco_desde INTEGER NOT NULL DEFAULT 0,
    imagem TEXT,
    link_bilhetes TEXT,
    organizador TEXT NOT NULL,
    email TEXT,
    telefone TEXT,
    estado TEXT NOT NULL DEFAULT 'pendente' CHECK (estado IN ('pendente', 'aprovado', 'rejeitado')),
    criado_em TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE sugestoes (
    id INTEGER PRIMARY KEY,
    local_id INTEGER NOT NULL REFERENCES locais(id),
    tipo TEXT NOT NULL,
    nome TEXT NOT NULL,
    descricao TEXT NOT NULL,
    distancia_m INTEGER NOT NULL
);

CREATE TABLE guias (
    id INTEGER PRIMARY KEY,
    tema TEXT NOT NULL,
    titulo TEXT NOT NULL,
    resumo TEXT NOT NULL,
    texto TEXT,
    imagem TEXT NOT NULL,
    destaque INTEGER NOT NULL DEFAULT 0
);

CREATE TABLE roteiro (
    id INTEGER PRIMARY KEY,
    guia_id INTEGER NOT NULL REFERENCES guias(id),
    momento TEXT NOT NULL,
    texto TEXT NOT NULL
);

CREATE TABLE lugares (
    id INTEGER PRIMARY KEY,
    nome TEXT NOT NULL,
    zona TEXT NOT NULL,
    descricao TEXT NOT NULL,
    imagem TEXT NOT NULL
);

CREATE TABLE oportunidades (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    evento TEXT NOT NULL,
    funcao TEXT NOT NULL,
    data TEXT NOT NULL,
    hora_inicio TEXT,
    hora_fim TEXT,
    local TEXT,
    remuneracao TEXT,
    vagas INTEGER NOT NULL CHECK (vagas > 0),
    descricao TEXT,
    empresa TEXT,
    email TEXT,
    estado TEXT NOT NULL DEFAULT 'pendente' CHECK (estado IN ('pendente', 'aberta', 'rejeitada')),
    criado_em TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE candidaturas (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    oportunidade_id INTEGER REFERENCES oportunidades(id) ON DELETE SET NULL,
    nome TEXT NOT NULL,
    email TEXT NOT NULL,
    telefone TEXT NOT NULL,
    funcoes TEXT,
    disponibilidade TEXT NOT NULL,
    experiencia TEXT,
    criado_em TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);
