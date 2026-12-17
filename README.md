# Coimbra 360

_Website_ que reúne num só lugar os eventos, a cultura e os lugares a descobrir em Coimbra.

Projeto da unidade curricular **Desenvolvimento para a Web**, da Licenciatura em Ciência de Dados para a Gestão (Coimbra Business School | ISCAC), ano letivo 2026/2027.

## Grupo

| Nº | Nome |
|---|---|
| 2024131057 | Luna Ferreira |
| 2024131564 | Matilde Gomes |

## Projeto

O Coimbra 360 é uma plataforma que reúne num só lugar os eventos, a cultura e os lugares a descobrir em Coimbra. 
Permite pesquisar eventos por data ou categoria, ver o local, horário e preço, quando aplicável aceder ao _link_ oficial de bilhetes e encontrar sugestões perto de cada evento. 
Inclui ainda guias da cidade, um mapa, um planeador de programas e uma área para organizadores publicarem eventos e pedirem staff para eventos.

## Como executar

Requisitos: PHP 8.0 ou superior, com as extensões `pdo_sqlite` e `mbstring`.

```
php bd/criar-bd.php
php -S localhost:8000
```

Abrir `http://localhost:8000`. O primeiro comando cria a base de dados `bd/coimbra360.sqlite` a partir de `bd/esquema.sql`, `bd/dados.sql` e `bd/dados-reais.sql`. Os eventos são espetáculos reais de Coimbra, com datas fixas. Voltar a executar o comando apaga o que tiver sido submetido.

Área de gestão: `http://localhost:8000/admin/entrar.php`, com o email `admin@coimbra360.pt` e a palavra-passe `coimbra360`. Os dados do administrador estão em `admin/config.php`, com a palavra-passe guardada em hash.

## Estrutura do _website_

O menu e o rodapé aparecem em todas as páginas, com o botão Publicar evento sempre em destaque. No telemóvel, o menu abre a partir do botão de menu.

```
Menu: Início | Eventos | Explorar Coimbra | Mapa | Trabalhar em Eventos | Favoritos | Publicar evento

index.php ............... pesquisa com calendário, agenda em destaque, categorias,
│                         "Faz o teu plano", fim de semana, guias e trabalho em eventos
├── eventos.php ......... agenda por dia, com pesquisa e filtros
│   └── evento.php ...... foto, descrição, local, preço, bilhetes, favoritos
│                         e sugestões "Perto do evento"
├── descobrir.php ....... guias da cidade e lugares a visitar
├── mapa.php ............ locais no mapa e eventos de cada zona
├── trabalhar.php ....... oportunidades, candidatura e pedido de equipa
├── favoritos.php ....... eventos guardados pelo utilizador
├── publicar.php ........ formulário de submissão para aprovação
└── admin/ .............. entrar, painel, eventos, oportunidades e candidaturas
```

Pastas: `bd/` (base de dados SQLite e scripts), `inc/` (cabeçalho, rodapé, funções e cartão de evento), `css/`, `js/`, `imagens/`, `uploads/eventos/` (fotografias enviadas) e `admin/`.

## Funcionalidades

- Agenda de eventos, por ordem cronológica e agrupada por dia
- Pesquisa por palavra-chave, data e categoria, com calendário no "Quando?" e atalhos (hoje, amanhã, fim de semana, gratuitos)
- Filtros na agenda por período, dia, categoria, zona e preço
- Página de cada evento com foto, descrição, data, hora, local, preço, organizador e ligação para os bilhetes no site oficial
- "Perto do evento": sugestões ordenadas por distância
- "Faz o teu plano": escolhe-se quando, o que apetece e o orçamento, e a agenda mostra os eventos que combinam
- Guias "Explorar Coimbra" e lugares a visitar
- Mapa com os locais dos eventos
- Favoritos guardados na sessão do navegador
- Formulário "Publicar evento", com validação, envio de fotografia e estado "pendente de aprovação"
- Área "Trabalhar em Eventos": oportunidades, candidatura e pedido de equipa
- Área de gestão, com login, para aprovar ou rejeitar eventos e oportunidades e ver as candidaturas
- Site adaptado a computador e telemóvel, com descrições nas imagens, navegação por teclado e formulários legíveis por leitores de ecrã

## Base de dados

SQLite, com as tabelas `categorias`, `locais`, `eventos`, `sugestoes`, `guias`, `roteiro`, `lugares`, `oportunidades` e `candidaturas`. O esquema está em `bd/esquema.sql`.

## Esquemas

Os esquemas foram feitos no [draw.io](https://app.diagrams.net) com a biblioteca de formas Mockups. O ficheiro original está em [`mockups/coimbra-360.drawio`](mockups/coimbra-360.drawio) e tem um separador para cada esquema: a página inicial e a página de um evento, cada uma em telemóvel e em computador. Na mesma pasta está a exportação de cada separador em imagem.

No telemóvel, cada página aparece em vários ecrãs, pela ordem em que se desce: a página inicial vai do topo até ao rodapé e termina com o menu aberto, e a página do evento mostra o topo, a informação e o fim da página. As fotografias aparecem como espaços reservados e as notas a laranja explicam o que fazem alguns elementos.

### Página inicial: _Mobile_

![Página inicial em telemóvel](mockups/inicio-mobile.png)

### Página inicial: _Desktop_

![Página inicial em computador](mockups/inicio-desktop.png)

### Evento: _Mobile_

![Página de um evento em telemóvel](mockups/evento-mobile.png)

### Evento: _Desktop_

![Página de um evento em computador](mockups/evento-desktop.png)


## Referências

Websites que serviram de referência e o que se aproveitou de cada um:

- [Airbnb](https://www.airbnb.pt/): pesquisa numa só barra com vários campos e cartões grandes com fotografia.
- [Time Out Portugal](https://www.timeout.pt/): agenda organizada por dias e secções de "o que fazer" com destaques.
- [Eventbrite](https://www.eventbrite.pt/): página de evento com a informação prática e caixa de bilhetes com o botão de compra sempre visível.
- [Google Maps](https://www.google.com/maps): mapa com pontos de interesse e distâncias a pé, usado em "Perto do evento".
- [Visit Lisboa](https://www.visitlisboa.com/): guias da cidade e sugestões de lugares a visitar, base para Explorar Coimbra.
- [Indeed](https://pt.indeed.com/): lista de oportunidades e formulário de candidatura, base para Trabalhar em Eventos.
- [Coimbragenda](https://www.coimbragenda.pt/): agenda de eventos de Coimbra e organização por datas e categorias.
- [TAGV](https://tagv.pt/): programação de espetáculos e apresentação da informação de cada sessão.