PRAGMA foreign_keys = ON;

INSERT INTO categorias (id, nome, resumo, imagem) VALUES
(1, 'Música', 'Concertos · Fado de Coimbra', 'imagens/convento-sao-francisco.jpg'),
(2, 'Teatro, Cinema e Exposições', 'Teatro · Cinema · Exposições', 'imagens/igreja-santa-cruz-azulejos.jpg'),
(3, 'Desporto', 'Futebol e Académica · Futsal', 'imagens/estadio-cidade-coimbra.jpg'),
(4, 'Festas e Vida Noturna', 'Festas · Bares e música ao vivo', 'imagens/rua-quebra-costas.jpg'),
(5, 'Gastronomia', 'Experiências · Provas', 'imagens/leitao-bairrada.jpg'),
(6, 'Tradições, Feiras e Mercados', 'Tradições · Feiras e mercados', 'imagens/mosteiro-santa-cruz.jpg'),
(7, 'Família e Crianças', 'Atividades para crianças', 'imagens/portugal-dos-pequenitos.jpg'),
(8, 'Universidade e Vida Académica', 'Vida académica · Universidade', 'imagens/estudantes-coimbra.jpg'),
(9, 'Natureza e Ar Livre', 'Passeios e visitas · Natureza', 'imagens/jardim-botanico.jpg'),
(10, 'Conferências, Formação e Negócios', 'Conferências · Congressos', 'imagens/paco-das-escolas.jpg');

INSERT INTO locais (id, nome, zona, morada) VALUES
(1, 'Mercado Municipal D. Pedro V', 'Baixa', NULL),
(2, 'Largo da Sé Velha', 'Alta', NULL),
(3, 'Salão Brazil', 'Baixa', NULL),
(4, 'Paço das Escolas', 'Alta', NULL),
(5, 'Teatro Académico de Gil Vicente', 'Praça da República', NULL),
(6, 'Estádio Cidade de Coimbra', 'Restante cidade', NULL),
(7, 'Mosteiro de Santa Cruz', 'Baixa', NULL),
(8, 'Convento São Francisco', 'Santa Clara', 'Avenida da Guarda Inglesa, Santa Clara'),
(9, 'Portugal dos Pequenitos', 'Santa Clara', NULL),
(10, 'Parque Verde do Mondego', 'Margem do Mondego', NULL),
(11, 'Jardim Botânico', 'Alta', NULL);

INSERT INTO eventos (titulo, categoria_id, subcategoria, descricao, data, hora, local_id, preco, preco_desde, imagem, link_bilhetes, organizador, email, estado) VALUES
('Mercado ao Fim da Tarde', 6, NULL, 'Produtores locais e bancas de fim de tarde no mercado da Baixa, com pão, queijo, fruta e doçaria. Entrada livre.', date('now'), '18:00', 1, 0, 0, 'imagens/mosteiro-santa-cruz.jpg', NULL, 'Organização de demonstração', 'demo@coimbra360.pt', 'aprovado'),
('Serenata de Outono na Sé Velha', 1, NULL, 'Uma serenata ao ar livre à porta da Sé Velha, com guitarra de Coimbra e canto. Chega cedo para teres lugar.', date('now'), '21:30', 2, 0, 0, 'imagens/se-velha.jpg', NULL, 'Organização de demonstração', 'demo@coimbra360.pt', 'aprovado'),
('Jazz no Salão: Trio de Outono', 4, NULL, 'Uma noite de jazz ao vivo no Salão Brazil, com um trio e repertório de standards. Lotação limitada.', date('now'), '22:30', 3, 8, 0, 'imagens/rua-quebra-costas.jpg', NULL, 'Organização de demonstração', 'demo@coimbra360.pt', 'aprovado'),
('Visita Noturna ao Paço das Escolas', 9, NULL, 'Visita guiada ao Paço das Escolas à luz da noite, com passagem pelo pátio e pelas salas históricas. Grupos pequenos, marcação recomendada.', date('now', '+1 day'), '19:00', 4, 15, 0, 'imagens/biblioteca-joanina.jpg', NULL, 'Organização de demonstração', 'demo@coimbra360.pt', 'aprovado'),
('Ciclo de Cinema Europeu', 2, 'Cinema', 'Sessões de filmes europeus em versão original legendada, no Teatro Académico de Gil Vicente.', date('now', '+1 day'), '21:30', 5, 4, 0, 'imagens/igreja-santa-cruz-azulejos.jpg', NULL, 'Organização de demonstração', 'demo@coimbra360.pt', 'aprovado'),
('Exposição: O Azulejo em Coimbra', 2, 'Exposições', 'Uma exposição sobre a história e os padrões do azulejo na cidade, no Mosteiro de Santa Cruz. Entrada livre.', date('now', 'weekday 6'), '10:00', 7, 0, 0, 'imagens/mosteiro-santa-cruz.jpg', NULL, 'Organização de demonstração', 'demo@coimbra360.pt', 'aprovado'),
('Académica: jogo em casa', 3, 'Futebol', 'Jogo da Académica no Estádio Cidade de Coimbra. Os bilhetes têm preços diferentes consoante a bancada.', date('now', 'weekday 6'), '15:30', 6, 10, 1, 'imagens/estadio-cidade-coimbra.jpg', NULL, 'Organização de demonstração', 'demo@coimbra360.pt', 'aprovado'),
('Passeio: Coimbra ao Entardecer', 9, NULL, 'Um passeio a pé pelos miradouros e ruelas da Alta ao final da tarde, com partida no Largo da Sé Velha.', date('now', 'weekday 6'), '17:30', 2, 0, 0, 'imagens/coimbra-vista.jpg', NULL, 'Organização de demonstração', 'demo@coimbra360.pt', 'aprovado'),
('Orquestra de Câmara: de Vivaldi a Piazzolla', 1, 'Música clássica', 'Um programa que atravessa três séculos, na grande sala do Convento São Francisco.' || char(10) || 'A Orquestra de Câmara do Centro começa pelas Quatro Estações de Vivaldi e termina com os tangos de Piazzolla. O concerto dura cerca de 90 minutos, com intervalo. As portas abrem meia hora antes.', date('now', 'weekday 6'), '21:00', 8, 18, 0, 'imagens/convento-sao-francisco.jpg', 'https://www.coimbraconvento.pt/pt/agenda/', 'Orquestra de Câmara do Centro (demonstração)', 'demo@coimbra360.pt', 'aprovado'),
('Oficina de Arquitetura para Crianças', 7, NULL, 'Uma oficina para crianças em que se constroem pequenos edifícios com materiais simples, no Portugal dos Pequenitos.', date('now', 'weekday 0'), '10:30', 9, 6, 0, 'imagens/portugal-dos-pequenitos.jpg', NULL, 'Organização de demonstração', 'demo@coimbra360.pt', 'aprovado'),
('Brunch Junto ao Rio', 5, NULL, 'Um brunch ao ar livre junto ao Mondego, com produtos da região e mesa partilhada.', date('now', 'weekday 0'), '11:00', 10, 22, 0, 'imagens/parque-do-mondego.jpg', NULL, 'Organização de demonstração', 'demo@coimbra360.pt', 'aprovado'),
('O Jardim no Outono: visita botânica', 9, NULL, 'Uma visita guiada ao Jardim Botânico para ver as cores da estação, as estufas e a mata de bambu.', date('now', 'weekday 0'), '15:00', 11, 5, 0, 'imagens/jardim-botanico.jpg', NULL, 'Organização de demonstração', 'demo@coimbra360.pt', 'aprovado');

INSERT INTO sugestoes (local_id, tipo, nome, descricao, distancia_m) VALUES
(8, 'Onde comer', 'Arcadas, Quinta das Lágrimas', 'Restaurante do hotel, para uma ocasião especial.', 490),
(8, 'Onde comer', 'Zé Manel dos Ossos', 'Tasca pequena e muito procurada.', 540),
(8, 'Onde comer', 'Solar do Bacalhau', 'Bacalhau em várias versões, na Rua da Sota.', 660),
(8, 'Onde comer', 'O Trovador', 'Restaurante tradicional ao lado da Sé Velha.', 670);

INSERT INTO guias (id, tema, titulo, resumo, texto, imagem, destaque) VALUES
(1, 'Roteiro', '48 horas em Coimbra', 'Da Alta universitária à margem de Santa Clara: um fim de semana a pé, sem pressa.', 'Um fim de semana a pé: a Alta e a Biblioteca Joanina no primeiro dia, a Baixa e o fado à noite, Santa Clara e o rio no segundo.', 'imagens/coimbra-e-mondego.jpg', 1),
(2, 'Gastronomia', 'Onde jantar antes de um espetáculo', 'Restaurantes perto do TAGV, do Convento São Francisco e da Alta.', NULL, 'imagens/leitao-bairrada.jpg', 0),
(3, 'Universidade', 'Coimbra Académica', 'O traje, a Latada, a Queima das Fitas e a Alta, património da UNESCO.', NULL, 'imagens/estudantes-coimbra.jpg', 0),
(4, 'Família', 'Coimbra com crianças', 'O Portugal dos Pequenitos, parques e jardins com espaço para correr.', NULL, 'imagens/portugal-dos-pequenitos.jpg', 0),
(5, 'Sugestões', 'O que fazer num dia de chuva', 'Museus, a Biblioteca Joanina e cafés históricos.', NULL, 'imagens/biblioteca-joanina.jpg', 0),
(6, 'Ar livre', 'Passeios junto ao Mondego', 'Do Parque Verde à Mata do Choupal, sempre ao lado do rio.', NULL, 'imagens/ponte-pedro-ines.jpg', 0);

INSERT INTO roteiro (guia_id, momento, texto) VALUES
(1, 'Dia 1, de manhã', 'a Alta e a Universidade'),
(1, 'Dia 1, à tarde', 'o Quebra Costas e a Baixa'),
(1, 'Dia 1, à noite', 'fado de Coimbra'),
(1, 'Dia 2', 'Santa Clara e o Mondego');

INSERT INTO lugares (nome, zona, descricao, imagem) VALUES
('Paço das Escolas', 'Alta', 'O antigo palácio real, hoje o coração da Universidade.', 'imagens/paco-das-escolas.jpg'),
('Biblioteca Joanina', 'Alta', 'Biblioteca barroca do século XVIII. Visita com hora marcada.', 'imagens/biblioteca-joanina.jpg'),
('Sé Velha', 'Alta', 'Catedral românica do século XII, palco das serenatas.', 'imagens/se-velha.jpg'),
('Mosteiro de Santa Cruz', 'Baixa', 'Onde estão os túmulos dos primeiros reis de Portugal.', 'imagens/mosteiro-santa-cruz.jpg'),
('Quinta das Lágrimas', 'Santa Clara', 'Jardins ligados à história de Pedro e Inês.', 'imagens/quinta-das-lagrimas.jpg'),
('Jardim Botânico', 'Alta', 'Jardim da Universidade, com estufas e mata de bambu.', 'imagens/jardim-botanico.jpg');

INSERT INTO oportunidades (evento, funcao, data, hora_inicio, hora_fim, local, remuneracao, vagas, descricao, estado) VALUES
('Congresso de Saúde Digital', 'Hospedeira de congresso', date('now', '+7 day'), '08:00', '18:00', 'Convento São Francisco', '75 € por dia', 4, 'Receção e credenciação dos participantes. Português e inglês fluentes.', 'aberta'),
('Orquestra de Câmara: de Vivaldi a Piazzolla', 'Assistente de sala', date('now', 'weekday 6'), '19:30', '23:30', 'Convento São Francisco', '40 €', 6, 'Acolher o público e indicar os lugares na sala.', 'aberta'),
('Académica: jogo em casa', 'Staff de bilheteira', date('now', 'weekday 6'), '13:00', '18:00', 'Estádio Cidade de Coimbra', '45 €', 8, 'Controlo de entradas e apoio aos adeptos nas portas.', 'aberta'),
('Prova de Vinhos da Bairrada', 'Promotor', date('now', '+8 day'), '17:00', '22:00', 'Mercado Municipal D. Pedro V', '50 €', 3, 'Apresentar os produtores e orientar os visitantes.', 'aberta');
