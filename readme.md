# Tema WordPress: Birô de Inovação nos Municípios

Este repositório contém o código-fonte do tema WordPress customizado para o Birô de Inovação nos Municípios. O projeto foi desenvolvido sob os princípios de *Craft Design*, priorizando alta performance, modularidade, acessibilidade (WCAG 2.1 AA) e desacoplamento entre a camada de dados e a camada de apresentação. Não há dependência de construtores de páginas (page builders).

## 1. Arquitetura do Sistema

A estrutura de ficheiros foi desenhada para isolar a lógica de negócios da interface de utilizador (UI).
```text
biro-theme/
├── style.css                  # Metadados do tema e diretivas Tailwind base
├── functions.php              # Bootstrap do tema (Carregamento de dependências)
├── index.php                  # Fallback estrutural
├── header.php                 # Cabeçalho global, navegação e atributos ARIA
├── footer.php                 # Rodapé global e injeção de scripts
├── 404.php                    # Tratamento de rotas inexistentes
│
├── inc/                       # Lógica de Backend (Isolada)
│   ├── setup.php              # Configuração de suporte (menus, thumbnails, scripts)
│   ├── customizer.php         # Opções globais do painel (contactos, redes sociais, métricas)
│   ├── cpts.php               # Registo de Custom Post Types e Taxonomias
│   └── metaboxes.php          # Configuração de campos personalizados nativos
│
├── template-parts/            # Componentes Visuais (Front-end)
│   ├── section-hero.php       # Cabeçalho dinâmico de páginas
│   ├── section-cta.php        # Bloco de conversão global
│   └── cards/                 
│       ├── card-projeto.php   # Renderização semântica de Iniciativas
│       ├── card-evento.php    # Renderização semântica de Eventos
│       └── card-equipa.php    # Renderização semântica de Pesquisadores
│
├── templates/                 # Modelos de Página Estáticos
│   ├── page-areas.php         # Modelo: Áreas de Atuação
│   ├── page-nexus.php         # Modelo: IMD Nexus
│   └── page-parcerias.php     # Modelo: Parcerias
│
├── archive-*.php              # Templates de listagem (Iniciativas, Equipa, Eventos)
├── single-*.php               # Templates singulares (Iniciativas, Eventos)
│
└── assets/                    # Ativos Estáticos
    ├── js/
    │   ├── main.js            # Interatividade global (Menu, Scroll)
    │   ├── filters.js         # Lógica de filtragem DOM em tempo real
    │   └── countdown.js       # Motor do cronómetro de eventos
    └── img/                   # Logotipos e SVGs estruturais
```


## 2. Entidades de Dados (Custom Post Types)
O ecossistema de conteúdo é gerido através de quatro Custom Post Types (CPTs) principais, cada um com as suas taxonomias e metadados dedicados:

Iniciativas (iniciativas): Projetos e casos de sucesso.

Taxonomias: categoria_projeto, status_projeto.

Metadados: Município, Período, Investimento, População, Tecnologias, KPIs quantitativos.

Equipa (equipa): Pesquisadores e colaboradores.

Taxonomias: area_atuacao, nivel_academico.

Metadados: Cargo, Instituição, Especialização, Contagem de projetos.

Eventos (eventos): Agenda de workshops e conferências.

Taxonomias: tipo_evento, participacao.

Metadados: Data de início, Hora, Local, Vagas, Link de inscrição.

Parceiros (parceiros): Entidades colaboradoras.

Taxonomias: tipo_parceiro.

Metadados: URL do parceiro, Logotipo (Thumbnail).

## 3. Tecnologias Utilizadas
CSS Framework: Tailwind CSS (via CDN para compilação JIT no escopo do projeto).
Tipografia: Google Fonts (Inter para corpo de texto, Manrope para cabeçalhos).
JavaScript: Vanilla JS (ES6+), sem dependência de jQuery para manipulação do DOM e filtragem de componentes.

## 4. Procedimentos de Instalação e Provisionamento
Para instalar e configurar o tema num ambiente WordPress virgem, execute os seguintes passos:
Aceda ao diretório de temas do WordPress: cd wp-content/themes/.
Execute o script de provisionamento incluído no repositório: ./setup-biro.sh.
Nota: O script criará a árvore de ficheiros completa com o código boilerplate necessário.
Aceda ao painel de administração do WordPress (wp-admin).
Navegue até Aparência > Temas e ative o tema "Birô de Inovação nos Municípios".
Navegue até Configurações > Links Permanentes (Permalinks) e selecione a opção Nome do Post. Clique em Guardar Alterações para forçar a reescrita das regras de roteamento dos novos CPTs.

## 5. Dinâmica de Filtragem de Conteúdo
As listagens (archive-iniciativas.php, archive-equipa.php, archive-eventos.php) não utilizam filtragem baseada em requisições assíncronas ao servidor (AJAX). O processo de filtragem opera estritamente no lado do cliente (Client-Side) através do ficheiro assets/js/filters.js.

O script interceta atributos data-* (ex: data-category, data-expertise) embutidos nos Template Parts dos cartões, alterando a classe utilitária hidden para exibir ou ocultar os componentes em tempo real de acordo com as seleções do utilizador.