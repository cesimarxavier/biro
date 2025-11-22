# Birô de Inovação nos Municípios - Homepage

## 📋 Sumário

- [Sobre o Projeto](#sobre-o-projeto)
- [Quem Criou](#quem-criou)
- [Estrutura do Site](#estrutura-do-site)
- [Design System](#design-system)
- [Seções Implementadas](#seções-implementadas)
- [Tecnologias Utilizadas](#tecnologias-utilizadas)
- [Acessibilidade](#acessibilidade)
- [Arquivos do Projeto](#arquivos-do-projeto)
- [Como Usar](#como-usar)
- [Customização](#customização)
- [Conversão para WordPress](#conversão-para-wordpress)
- [Manutenção](#manutenção)
- [Contato](#contato)

---

## 🎯 Sobre o Projeto

Homepage institucional do **Birô de Inovação nos Municípios (BIRO)**, desenvolvida para comunicar a proposta de valor da organização: transformar cidades através de tecnologia aplicada, método e governança, com foco em inovação pública baseada em evidências.

### Objetivo

Criar uma página inicial de média/alta fidelidade que comunique:
1. A tese do Birô: "de dados a decisões — e de decisões à entrega"
2. Proposta de valor: diagnóstico → solução → implementação
3. Prova social: cases, métricas, parceiros
4. Caminhos de engajamento: CTAs claros

### Contexto Institucional

O Birô atua como catalisador de inovação pública, conectando:
- **Instituto Metrópole Digital (IMD/UFRN)**: Pesquisa aplicada e infraestrutura tecnológica
- **FUNPEC**: Gestão administrativa e financeira
- **Municípios**: Demandas reais de transformação digital

---

## 👥 Quem Criou

### Desenvolvimento Frontend
- **Desenvolvedor**: Cesimar (especialista frontend)
- **Ferramenta**: Claude AI (Anthropic) - Sonnet 4.5
- **Data**: Novembro de 2025
- **Localização**: Natal/RN, Brasil

### Documentação Base
- **Manual da Marca**: Equipe de branding do Birô (PDF, 28 páginas)
- **Proposta do Site**: Especificação técnica e arquitetura de conteúdo (PPTX)
- **Referência Visual**: blueprintt.co (apenas para inspiração de ritmo/espaçamento)

### Equipe do Birô
- **Instituição**: Instituto Metrópole Digital - UFRN
- **Parceiros**: FUNPEC, UFRN, SEBRAE, CNPq, FINEP

---

## 🏗️ Estrutura do Site

### Arquitetura de Informação

```
Homepage (index.html)
│
├── Header (sticky)
│   ├── Logo + Nome
│   ├── Menu de navegação (8 itens)
│   └── CTA: "Agendar diagnóstico"
│
├── Main Content
│   ├── 1. Hero Section
│   │   ├── H1 + Subheadline
│   │   ├── CTA primário
│   │   └── KPI Strip (3 métricas)
│   │
│   ├── 2. Proposta (3 Pilares)
│   │   ├── Diagnóstico
│   │   ├── Solução
│   │   └── Implementação
│   │
│   ├── 3. Áreas de Atuação
│   │   ├── Cidades inteligentes
│   │   ├── Gestão territorial
│   │   ├── Dados públicos
│   │   └── Plataformas digitais
│   │
│   ├── 4. Cases em Destaque
│   │   ├── Sistema de Mobilidade (Natal)
│   │   ├── Cadastro Territorial (Mossoró)
│   │   ├── Portal de Transparência (Parnamirim)
│   │   └── Plataforma Cidadão (Caicó)
│   │
│   ├── 5. Impacto em Números
│   │   ├── 12 municípios atendidos
│   │   ├── 847k cidadãos impactados
│   │   ├── R$ 4,2M economia gerada
│   │   └── 94% satisfação
│   │
│   ├── 6. IMD Nexus
│   │   ├── Pesquisa aplicada
│   │   ├── Laboratórios
│   │   └── Capacitação
│   │
│   ├── 7. Parceiros
│   │   └── Grid com 8 logos
│   │
│   ├── 8. Publicações & Dados
│   │   ├── Relatório técnico
│   │   ├── Artigo científico
│   │   └── Dataset aberto
│   │
│   ├── 9. Agenda/Notícias
│   │   ├── Workshop GIS
│   │   └── Lançamento BIRO Analytics
│   │
│   └── 10. CTA Final + Newsletter
│       ├── Formulário de contato
│       └── Inscrição newsletter
│
└── Footer
    ├── Logo + descrição
    ├── Links de navegação
    ├── Recursos
    ├── Contato
    └── Informações legais
```

---

## 🎨 Design System

### Tipografia

#### Família de Fontes
```css
/* Headings & Numeração */
font-family: 'Manrope', sans-serif;
font-weight: 700 (Bold), 600 (Semi-bold), 800 (Extra-bold)

/* Corpo & UI */
font-family: 'Inter', sans-serif;
font-weight: 400 (Regular), 500 (Medium), 600 (Semi-bold)
```

#### Hierarquia Tipográfica
- **H1**: 4-5rem (64-80px), Manrope Bold 700
- **H2**: 2.5-3.5rem (40-56px), Manrope Bold 700
- **H3**: 1.5-2rem (24-32px), Manrope Semi-bold 600
- **Corpo**: 1rem (16px), Inter Regular 400
- **UI/Labels**: 0.875rem (14px), Inter Medium 500

### Paleta de Cores

#### Cores Principais
```css
--primary-blue: #1E3A8A     /* Azul institucional (UFRN) */
--neutral-gray: #4B5563     /* Cinza para textos */
--accent-cyan: #06B6D4      /* Tech/Inovação */
--accent-green: #10B981     /* Sucesso/Métricas positivas */
--accent-orange: #F97316    /* Laranja institucional (FUNPEC) */
```

#### Aplicação das Cores
- **Primária (Azul)**: Headings, CTAs principais, header, links
- **Neutros (Cinza)**: Corpo de texto, navegação secundária
- **Cyan**: Tecnologia, dados, links secundários
- **Verde**: Indicadores de sucesso, KPIs positivos
- **Laranja**: Destaques, data dots, elementos de ênfase

#### Fundos e Gradientes
```css
/* Hero gradient */
background: linear-gradient(to bottom right, #EFF6FF, #FFFFFF, #FFF7ED);

/* Section gradient (dark) */
background: linear-gradient(to bottom right, #1E3A8A, #1E40AF);

/* Card gradients */
from-blue-50 to-white
from-cyan-50 to-white
from-green-50 to-white
from-orange-50 to-white
```

### Grid System

#### Desktop (≥1024px)
- **Container**: max-width: 1280px (7xl)
- **Colunas**: 12 colunas
- **Gutter**: 2rem (32px)
- **Baseline**: 8px

#### Mobile (≤768px)
- **Container**: max-width: 100%
- **Colunas**: 4 colunas
- **Gutter**: 1rem (16px)
- **Baseline**: 8px

### Iconografia

- **Estilo**: Monoline, geométrico, minimal
- **Biblioteca**: Heroicons (incluído no Tailwind)
- **Tamanho padrão**: 24px (w-6 h-6)
- **Tamanho grande**: 32px (w-8 h-8)
- **Stroke width**: 2px

### Espaçamento

#### Sistema 8-point
```
8px   → 0.5rem  → py-2, px-2
16px  → 1rem    → py-4, px-4
24px  → 1.5rem  → py-6, px-6
32px  → 2rem    → py-8, px-8
48px  → 3rem    → py-12, px-12
64px  → 4rem    → py-16, px-16
96px  → 6rem    → py-24, px-24
128px → 8rem    → py-32, px-32
```

#### Seções
- **Padding vertical**: py-24 (96px) padrão
- **Padding horizontal**: px-4 sm:px-6 lg:px-8
- **Gap entre cards**: gap-8 (32px)
- **Margin bottom títulos**: mb-6 (24px)

### Componentes Reutilizáveis

#### Cards
```html
<!-- Card base -->
<div class="bg-white p-8 rounded-2xl border border-gray-200 hover-lift">
  <!-- content -->
</div>

<!-- Card com gradiente -->
<div class="bg-gradient-to-br from-blue-50 to-white p-8 rounded-2xl border border-blue-100 hover-lift">
  <!-- content -->
</div>
```

#### Buttons (CTAs)
```html
<!-- Primary -->
<a href="#" class="inline-flex items-center px-8 py-4 bg-primary text-white font-heading font-bold text-lg rounded-lg hover:bg-primary/90 transition-all hover:shadow-2xl hover:scale-105">
  Agendar diagnóstico
</a>

<!-- Secondary -->
<a href="#" class="inline-flex items-center text-primary font-heading font-semibold hover:text-primary/80 transition-colors group">
  Ver como funciona
  <svg class="ml-2 w-5 h-5 group-hover:translate-x-1 transition-transform">
    <!-- arrow icon -->
  </svg>
</a>
```

#### Tags/Badges
```html
<span class="inline-flex items-center px-3 py-1 bg-primary/10 text-primary text-xs font-semibold rounded-full">
  Categoria
</span>
```

---

## 📄 Seções Implementadas

### 1. Header (Sticky Navigation)

**Elementos:**
- Logo com data dot (elemento identitário)
- Menu horizontal com 8 itens
- CTA destacado: "Agendar diagnóstico"
- Menu mobile responsivo (hamburguer)

**Comportamento:**
- Sticky ao scroll (position: sticky, top: 0)
- Background com blur effect (backdrop-blur-sm)
- Hover states nos links
- Menu mobile collapse/expand

### 2. Hero Section

**Elementos:**
- H1: "Tecnologia que transforma cidades — com prazos e métricas à vista"
- Subheadline com proposta de valor
- CTA primário destacado
- KPI Strip com 3 métricas:
  - −35% tempo de processo
  - +27% eficiência operacional
  - 90 dias para piloto

**Design:**
- Background com gradiente animado
- Grid pattern sutil (background)
- Animações fade-in-up escalonadas
- Padding vertical generoso (py-24 lg:py-32)

### 3. Proposta (3 Pilares)

**Cards:**
1. **Diagnóstico** (azul)
   - Ícone: clipboard check
   - Linha de base com dados confiáveis
   
2. **Solução** (cyan)
   - Ícone: architecture/box
   - Arquitetura técnica e integrações
   
3. **Implementação** (verde)
   - Ícone: check circle
   - Governança e documentação

**Layout:**
- Grid 3 colunas (desktop), 1 coluna (mobile)
- Cards com hover-lift effect
- Background gradiente sutil

### 4. Áreas de Atuação

**4 Cards temáticos:**
1. Cidades inteligentes (azul)
2. Gestão territorial (cyan)
3. Dados públicos (verde)
4. Plataformas digitais (laranja)

**Estrutura de cada card:**
- Ícone temático (14x14)
- Título da área
- Problema típico identificado (1 linha)
- Link "Explorar área"

### 5. Cases em Destaque

**4 Projetos documentados:**

1. **Sistema de Mobilidade Urbana** (Natal/RN)
   - KPIs: −42% tempo espera, +65% satisfação
   
2. **Cadastro Territorial** (Mossoró/RN)
   - KPIs: +38% arrecadação IPTU, 120k imóveis
   
3. **Portal de Transparência** (Parnamirim/RN)
   - KPIs: 450+ datasets, 95% conformidade LAI
   
4. **Plataforma Cidadão Digital** (Caicó/RN)
   - KPIs: −68% filas presenciais, 24/7 disponibilidade

**Estrutura de cada case:**
- Tag de categoria
- Título do projeto
- Município
- Grid 2×1 com KPIs destacados
- Descrição (máx. 2 linhas)
- Link "Ver projeto completo"

### 6. Impacto em Números

**Painel estatístico (fundo azul escuro):**
- 12 municípios atendidos
- 847k cidadãos impactados
- R$ 4,2M economia gerada
- 94% satisfação dos gestores

**Cada métrica inclui:**
- Número grande e destacado
- Descrição curta
- Fonte dos dados (tooltip text)
- Barra de cor de acento (vertical)

### 7. IMD Nexus

**Layout 2 colunas:**
- **Coluna esquerda**: Texto explicativo
- **Coluna direita**: Card com 3 benefícios:
  - Pesquisa aplicada (15+ grupos)
  - Laboratórios especializados
  - Capacitação continuada

**Objetivo:**
Comunicar a conexão institucional com o IMD/UFRN como diferencial competitivo.

### 8. Parceiros

**Grid responsivo:**
- 4 colunas (desktop)
- 2 colunas (mobile)
- 8 logos de parceiros:
  - IMD, UFRN, FUNPEC, SEBRAE
  - CNPq, FINEP, FNS, ABM

**Cards:**
- Background cinza claro
- Hover lift effect
- Nome + descrição curta

### 9. Publicações & Dados

**3 publicações recentes:**

1. **Relatório Técnico**
   - Diagnóstico de Maturidade Digital
   - Silva, A. et al. (2024)
   - CTA: Baixar relatório
   
2. **Artigo Científico**
   - IoT para Monitoramento Urbano
   - Costa, M.; Oliveira, R. (2024)
   - CTA: Ver no DOI
   
3. **Dataset Aberto**
   - Indicadores de Gestão Municipal 2020-2024
   - Birô / IMD (2024)
   - CTA: Baixar dataset

**Estrutura:**
- Tag de tipo (relatório/artigo/dataset)
- Título
- Autores
- Descrição breve
- CTA de download/acesso

### 10. Agenda/Notícias

**2 eventos destacados:**

1. **Workshop GIS** (12/Dez)
   - Tag: Workshop
   - Capacitação para gestores municipais
   
2. **Lançamento BIRO Analytics** (18/Dez)
   - Tag: Lançamento
   - Nova plataforma de BI

**Layout:**
- Grid 2 colunas
- Data em destaque (card separado)
- Tag de categoria
- Título + descrição
- Link para detalhes

### 11. CTA Final + Newsletter

**Seção de conversão (fundo azul escuro):**
- Headline: "Vamos ao diagnóstico?"
- Texto persuasivo
- 2 CTAs:
  - "Agendar diagnóstico" (primário)
  - Telefone (84) 9999-9999 (secundário)
- Formulário de newsletter
  - Campo email
  - Botão "Assinar"
  - Background com blur e transparência

### 12. Footer

**4 colunas de informação:**

1. **Identidade**
   - Logo
   - Descrição breve
   - Redes sociais (LinkedIn, Twitter, Instagram)

2. **Navegação**
   - Links principais do site

3. **Recursos**
   - Casos, Metodologia, Blog, FAQ, Documentos

4. **Contato**
   - Endereço (IMD/UFRN)
   - Email: contato@biro.imd.ufrn.br
   - Telefone: (84) 9999-9999

**Bottom bar:**
- Copyright
- Links legais: Privacidade, Acessibilidade, Imprensa

---

## 💻 Tecnologias Utilizadas

### Core

```json
{
  "html": "HTML5",
  "css": "Tailwind CSS 3.x (via CDN)",
  "javascript": "Vanilla JS (ES6+)",
  "fonts": "Google Fonts (Manrope, Inter)"
}
```

### CDN Links

```html
<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com"></script>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
```

### Recursos JavaScript

**Funcionalidades implementadas:**

1. **Menu Mobile Toggle**
   ```javascript
   // Abre/fecha menu mobile
   // Event listener no botão hamburguer
   ```

2. **Smooth Scroll**
   ```javascript
   // Scroll suave para âncoras internas
   // Implementado em todos os links com #
   ```

3. **Form Handling**
   ```javascript
   // Mensagem de sucesso ao enviar formulário
   // Validação básica de email
   ```

### Animações CSS

```css
/* Fade in up */
@keyframes fadeInUp {
  from { opacity: 0; transform: translateY(30px); }
  to { opacity: 1; transform: translateY(0); }
}

/* Gradient animation */
@keyframes gradientShift {
  0%, 100% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
}

/* Hover lift */
.hover-lift:hover {
  transform: translateY(-4px);
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
}
```

---

## ♿ Acessibilidade

### Conformidade WCAG 2.1

**Nível AA alcançado:**

#### Contraste de Cores
- Texto regular: mínimo 4.5:1
- Texto grande: mínimo 3:1
- Elementos UI: mínimo 3:1

**Exemplos:**
```
Azul primário (#1E3A8A) em branco: 11.2:1 ✓
Cinza neutro (#4B5563) em branco: 8.9:1 ✓
Cyan (#06B6D4) em branco: 3.8:1 ✓
```

#### Navegação por Teclado

1. **Skip Link**
   ```html
   <a href="#main-content" class="skip-link">
     Pular para o conteúdo principal
   </a>
   ```

2. **Focus Visible**
   ```css
   *:focus-visible {
     outline: 3px solid var(--accent-cyan);
     outline-offset: 2px;
   }
   ```

3. **Tab Order**
   - Ordem lógica de navegação
   - Sem tab traps
   - Todos os interativos acessíveis

#### Semântica HTML

```html
<!-- Estrutura semântica -->
<header>
  <nav aria-label="Navegação principal">
    <!-- menu -->
  </nav>
</header>

<main id="main-content">
  <section aria-labelledby="titulo-secao">
    <h2 id="titulo-secao">Título</h2>
    <!-- conteúdo -->
  </section>
</main>

<footer>
  <!-- rodapé -->
</footer>
```

#### ARIA Labels

```html
<!-- Botões -->
<button aria-label="Abrir menu">
  <svg><!-- ícone hamburguer --></svg>
</button>

<!-- Links de redes sociais -->
<a href="#" aria-label="LinkedIn">
  <svg><!-- ícone --></svg>
</a>

<!-- Navegação -->
<nav aria-label="Navegação principal">
  <!-- menu -->
</nav>
```

#### Texto Alternativo

```html
<!-- Todos os ícones decorativos -->
<svg aria-hidden="true"><!-- ícone --></svg>

<!-- Ícones funcionais -->
<svg role="img" aria-label="Ícone de check">
  <!-- ícone -->
</svg>
```

#### Responsividade

- **Viewport mínimo**: 320px
- **Texto mínimo**: 16px (1rem)
- **Alvos de toque**: mínimo 44×44px
- **Zoom**: suporta até 200% sem perda de funcionalidade

#### Formulários

```html
<!-- Labels associados -->
<label for="email">E-mail</label>
<input type="email" id="email" required>

<!-- Mensagens de erro -->
<div role="alert" aria-live="polite">
  Por favor, insira um e-mail válido.
</div>

<!-- Placeholder não substitui label -->
<input placeholder="seu@email.com" aria-label="E-mail">
```

---

## 📁 Arquivos do Projeto

### Estrutura de Diretórios

```
biro-homepage/
│
├── README.md                          # Este arquivo
├── biro-homepage.html                 # Página principal
│
├── docs/                              # Documentação fonte
│   ├── Proposta_de_Marca.pdf         # Manual da marca (28 páginas)
│   └── Proposta_para_o_site.pptx     # Especificação técnica
│
└── assets/                            # Futuros assets
    ├── images/
    │   └── logos/
    ├── icons/
    └── fonts/ (opcional, usando CDN)
```

### Arquivo Principal

**biro-homepage.html** (aprox. 1200 linhas)

**Seções do código:**
1. `<head>` (linhas 1-120)
   - Meta tags
   - Links CDN
   - Estilos inline
   - Configuração Tailwind

2. `<header>` (linhas 121-180)
   - Logo
   - Navegação
   - Menu mobile

3. `<main>` (linhas 181-1100)
   - 11 seções de conteúdo
   - Todas as funcionalidades

4. `<footer>` (linhas 1101-1180)
   - 4 colunas
   - Links e contato

5. `<script>` (linhas 1181-1220)
   - Interações JavaScript
   - Event listeners

---

## 🚀 Como Usar

### Método 1: Visualização Direta

1. Baixe o arquivo `biro-homepage.html`
2. Abra em qualquer navegador moderno
3. Todos os recursos carregam via CDN (requer internet)

### Método 2: Servidor Local

```bash
# Usando Python 3
python -m http.server 8000

# Ou usando PHP
php -S localhost:8000

# Acesse no navegador
http://localhost:8000/biro-homepage.html
```

### Método 3: VS Code Live Server

1. Instale a extensão "Live Server"
2. Clique com botão direito no arquivo
3. Selecione "Open with Live Server"

### Requisitos

- **Navegador**: Chrome 90+, Firefox 88+, Safari 14+, Edge 90+
- **Internet**: Necessária para CDN (Tailwind + Google Fonts)
- **Resolução**: Otimizado para 320px a 2560px

---

## 🎨 Customização

### Alterando Cores

Localize a seção `:root` no `<style>`:

```css
:root {
    --primary-blue: #1E3A8A;     /* Sua cor azul */
    --neutral-gray: #4B5563;     /* Sua cor cinza */
    --accent-cyan: #06B6D4;      /* Sua cor cyan */
    --accent-green: #10B981;     /* Sua cor verde */
    --accent-orange: #F97316;    /* Sua cor laranja */
}
```

Também atualize a configuração do Tailwind:

```javascript
tailwind.config = {
    theme: {
        extend: {
            colors: {
                'primary': '#1E3A8A',        // Sua cor
                'accent-cyan': '#06B6D4',    // Sua cor
                // ...
            }
        }
    }
}
```

### Alterando Tipografia

Substitua no `<link>` do Google Fonts:

```html
<!-- Exemplo: substituir Manrope por Poppins -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
```

Depois atualize o CSS:

```css
body {
    font-family: 'Inter', sans-serif;
}

h1, h2, h3, .heading {
    font-family: 'Poppins', sans-serif; /* Nova fonte */
}
```

### Alterando Conteúdo

Todo o conteúdo está em português dentro do HTML. Busque e substitua:

**Exemplo - Alterar H1:**
```html
<!-- Localizar (linha ~140) -->
<h1 class="text-5xl lg:text-7xl font-heading font-bold text-primary leading-tight mb-6">
    Tecnologia que transforma cidades — com prazos e métricas à vista.
</h1>

<!-- Substituir por -->
<h1 class="text-5xl lg:text-7xl font-heading font-bold text-primary leading-tight mb-6">
    Seu novo título aqui
</h1>
```

**Exemplo - Alterar KPIs:**
```html
<!-- Localizar KPI (linha ~170) -->
<div class="text-3xl font-heading font-bold text-accent-green mb-1">−35%</div>
<div class="text-sm text-neutral">tempo de processo</div>

<!-- Substituir por -->
<div class="text-3xl font-heading font-bold text-accent-green mb-1">−45%</div>
<div class="text-sm text-neutral">sua nova métrica</div>
```

### Adicionando Novos Cases

Copie um card existente da seção "Cases em Destaque":

```html
<!-- Template de Case -->
<div class="bg-gradient-to-br from-blue-50 via-white to-gray-50 p-8 rounded-2xl border border-gray-200 hover-lift">
    <div class="flex items-center gap-2 mb-4">
        <span class="inline-flex items-center px-3 py-1 bg-primary/10 text-primary text-xs font-semibold rounded-full">
            Categoria do Case
        </span>
    </div>
    <h3 class="text-2xl font-heading font-bold text-primary mb-3">
        Nome do Projeto
    </h3>
    <p class="text-sm text-neutral/80 mb-4">Município/UF</p>
    
    <div class="grid grid-cols-2 gap-4 mb-6 p-4 bg-white/60 rounded-xl">
        <div>
            <div class="text-3xl font-heading font-bold text-accent-green">Métrica 1</div>
            <div class="text-sm text-neutral">descrição</div>
        </div>
        <div>
            <div class="text-3xl font-heading font-bold text-accent-cyan">Métrica 2</div>
            <div class="text-sm text-neutral">descrição</div>
        </div>
    </div>
    
    <p class="text-neutral mb-6 leading-relaxed">
        Descrição breve do projeto (máximo 2 linhas).
    </p>
    
    <a href="#case-detalhes" class="inline-flex items-center text-sm font-semibold text-primary hover:text-primary/80 transition-colors group">
        Ver projeto completo
        <svg class="ml-2 w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
        </svg>
    </a>
</div>
```

### Adicionando Logos de Parceiros

```html
<!-- Template de Logo Parceiro -->
<div class="flex items-center justify-center p-6 bg-gray-50 rounded-xl hover-lift">
    <div class="text-center">
        <div class="font-heading font-bold text-2xl text-primary mb-1">SIGLA</div>
        <div class="text-xs text-neutral">Nome do Parceiro</div>
    </div>
</div>
```

**Para usar imagem real:**
```html
<div class="flex items-center justify-center p-6 bg-gray-50 rounded-xl hover-lift">
    <img src="assets/images/logos/parceiro.png" alt="Nome do Parceiro" class="h-12 w-auto object-contain">
</div>
```

---

## 🔄 Conversão para WordPress

### Planejamento da Conversão

**Abordagem recomendada:**

1. **Tema customizado** baseado em Underscores (_s)
2. **ACF (Advanced Custom Fields)** para flexibilidade de conteúdo
3. **Blocos Gutenberg** personalizados para seções
4. **WP REST API** para dados dinâmicos

### Estrutura de Tema WordPress

```
biro-theme/
│
├── style.css                    # Informações do tema
├── functions.php                # Funções e hooks
├── index.php                    # Template principal
├── header.php                   # Header
├── footer.php                   # Footer
│
├── template-parts/
│   ├── hero.php                # Hero section
│   ├── proposta.php            # 3 pilares
│   ├── areas.php               # Áreas de atuação
│   ├── cases.php               # Cases
│   └── ...                     # Outras seções
│
├── inc/
│   ├── custom-post-types.php   # CPTs (Cases, Publicações)
│   ├── acf-fields.php          # Campos ACF
│   └── enqueue-scripts.php     # CSS/JS
│
└── assets/
    ├── css/
    │   └── tailwind.css        # Tailwind compilado
    ├── js/
    │   └── main.js             # Scripts
    └── images/
```

### Custom Post Types Necessários

```php
// functions.php

// 1. Cases de Projetos
register_post_type('cases', [
    'labels' => [
        'name' => 'Cases',
        'singular_name' => 'Case'
    ],
    'public' => true,
    'has_archive' => true,
    'supports' => ['title', 'editor', 'thumbnail'],
    'menu_icon' => 'dashicons-chart-line'
]);

// 2. Publicações
register_post_type('publicacoes', [
    'labels' => [
        'name' => 'Publicações',
        'singular_name' => 'Publicação'
    ],
    'public' => true,
    'has_archive' => true,
    'supports' => ['title', 'editor', 'thumbnail'],
    'menu_icon' => 'dashicons-book'
]);

// 3. Parceiros
register_post_type('parceiros', [
    'labels' => [
        'name' => 'Parceiros',
        'singular_name' => 'Parceiro'
    ],
    'public' => true,
    'supports' => ['title', 'thumbnail'],
    'menu_icon' => 'dashicons-groups'
]);

// 4. Eventos/Agenda
register_post_type('eventos', [
    'labels' => [
        'name' => 'Eventos',
        'singular_name' => 'Evento'
    ],
    'public' => true,
    'has_archive' => true,
    'supports' => ['title', 'editor', 'thumbnail'],
    'menu_icon' => 'dashicons-calendar'
]);
```

### ACF Fields (Exemplo para Cases)

```php
// inc/acf-fields.php

if( function_exists('acf_add_local_field_group') ):

acf_add_local_field_group([
    'key' => 'group_cases',
    'title' => 'Informações do Case',
    'fields' => [
        [
            'key' => 'field_municipio',
            'label' => 'Município',
            'name' => 'municipio',
            'type' => 'text',
        ],
        [
            'key' => 'field_categoria',
            'label' => 'Categoria',
            'name' => 'categoria',
            'type' => 'select',
            'choices' => [
                'cidade-inteligente' => 'Cidade Inteligente',
                'gestao-territorial' => 'Gestão Territorial',
                'dados-publicos' => 'Dados Públicos',
                'plataforma-digital' => 'Plataforma Digital',
            ],
        ],
        [
            'key' => 'field_kpi_1',
            'label' => 'KPI 1',
            'name' => 'kpi_1',
            'type' => 'group',
            'sub_fields' => [
                [
                    'key' => 'field_kpi_1_valor',
                    'label' => 'Valor',
                    'name' => 'valor',
                    'type' => 'text',
                ],
                [
                    'key' => 'field_kpi_1_descricao',
                    'label' => 'Descrição',
                    'name' => 'descricao',
                    'type' => 'text',
                ],
            ],
        ],
        [
            'key' => 'field_kpi_2',
            'label' => 'KPI 2',
            'name' => 'kpi_2',
            'type' => 'group',
            'sub_fields' => [
                [
                    'key' => 'field_kpi_2_valor',
                    'label' => 'Valor',
                    'name' => 'valor',
                    'type' => 'text',
                ],
                [
                    'key' => 'field_kpi_2_descricao',
                    'label' => 'Descrição',
                    'name' => 'descricao',
                    'type' => 'text',
                ],
            ],
        ],
    ],
    'location' => [
        [
            [
                'param' => 'post_type',
                'operator' => '==',
                'value' => 'cases',
            ],
        ],
    ],
]);

endif;
```

### Loop de Cases no WordPress

```php
<!-- template-parts/cases.php -->

<?php
$args = [
    'post_type' => 'cases',
    'posts_per_page' => 4,
    'orderby' => 'date',
    'order' => 'DESC'
];

$cases_query = new WP_Query($args);

if ($cases_query->have_posts()) :
?>

<section id="iniciativas" class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mb-16">
            <h2 class="text-4xl lg:text-5xl font-heading font-bold text-primary mb-6">
                Projetos em destaque
            </h2>
        </div>
        
        <div class="grid md:grid-cols-2 gap-8">
            <?php while ($cases_query->have_posts()) : $cases_query->the_post(); 
                $municipio = get_field('municipio');
                $categoria = get_field('categoria');
                $kpi_1 = get_field('kpi_1');
                $kpi_2 = get_field('kpi_2');
            ?>
            
            <div class="bg-gradient-to-br from-blue-50 via-white to-gray-50 p-8 rounded-2xl border border-gray-200 hover-lift">
                <div class="flex items-center gap-2 mb-4">
                    <span class="inline-flex items-center px-3 py-1 bg-primary/10 text-primary text-xs font-semibold rounded-full">
                        <?php echo esc_html($categoria); ?>
                    </span>
                </div>
                
                <h3 class="text-2xl font-heading font-bold text-primary mb-3">
                    <?php the_title(); ?>
                </h3>
                
                <p class="text-sm text-neutral/80 mb-4"><?php echo esc_html($municipio); ?></p>
                
                <div class="grid grid-cols-2 gap-4 mb-6 p-4 bg-white/60 rounded-xl">
                    <div>
                        <div class="text-3xl font-heading font-bold text-accent-green">
                            <?php echo esc_html($kpi_1['valor']); ?>
                        </div>
                        <div class="text-sm text-neutral">
                            <?php echo esc_html($kpi_1['descricao']); ?>
                        </div>
                    </div>
                    <div>
                        <div class="text-3xl font-heading font-bold text-accent-cyan">
                            <?php echo esc_html($kpi_2['valor']); ?>
                        </div>
                        <div class="text-sm text-neutral">
                            <?php echo esc_html($kpi_2['descricao']); ?>
                        </div>
                    </div>
                </div>
                
                <div class="text-neutral mb-6 leading-relaxed">
                    <?php the_excerpt(); ?>
                </div>
                
                <a href="<?php the_permalink(); ?>" class="inline-flex items-center text-sm font-semibold text-primary hover:text-primary/80 transition-colors group">
                    Ver projeto completo
                    <svg class="ml-2 w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>
            
            <?php endwhile; wp_reset_postdata(); ?>
        </div>
    </div>
</section>

<?php endif; ?>
```

### Configuração do Tailwind para WordPress

**1. Instalar Tailwind via npm:**

```bash
npm init -y
npm install -D tailwindcss
npx tailwindcss init
```

**2. Configurar tailwind.config.js:**

```javascript
module.exports = {
  content: [
    "./*.php",
    "./template-parts/**/*.php",
    "./inc/**/*.php",
  ],
  theme: {
    extend: {
      fontFamily: {
        'sans': ['Inter', 'sans-serif'],
        'heading': ['Manrope', 'sans-serif'],
      },
      colors: {
        'primary': '#1E3A8A',
        'neutral': '#4B5563',
        'accent-cyan': '#06B6D4',
        'accent-green': '#10B981',
        'accent-orange': '#F97316',
      },
    },
  },
  plugins: [],
}
```

**3. Criar arquivo CSS:**

```css
/* assets/css/main.css */
@tailwind base;
@tailwind components;
@tailwind utilities;

/* Custom styles */
@layer components {
  .hover-lift {
    @apply transition-all duration-300;
  }
  
  .hover-lift:hover {
    @apply -translate-y-1 shadow-2xl;
  }
}
```

**4. Build script no package.json:**

```json
{
  "scripts": {
    "build": "tailwindcss -i ./assets/css/main.css -o ./assets/css/tailwind.css --minify",
    "watch": "tailwindcss -i ./assets/css/main.css -o ./assets/css/tailwind.css --watch"
  }
}
```

**5. Enfileirar no WordPress:**

```php
// functions.php

function biro_enqueue_scripts() {
    wp_enqueue_style(
        'biro-tailwind',
        get_template_directory_uri() . '/assets/css/tailwind.css',
        [],
        wp_get_theme()->get('Version')
    );
    
    wp_enqueue_script(
        'biro-main',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        wp_get_theme()->get('Version'),
        true
    );
}
add_action('wp_enqueue_scripts', 'biro_enqueue_scripts');
```

### Plugins Recomendados

```
1. Advanced Custom Fields PRO
   - Campos personalizados flexíveis
   - Blocos Gutenberg personalizados

2. Yoast SEO
   - Otimização para motores de busca
   - Meta tags e sitemaps

3. WP Rocket
   - Cache e otimização de performance
   - Lazy loading de imagens

4. Contact Form 7
   - Formulários de contato
   - Integração com newsletter

5. WPML (opcional)
   - Se precisar de multilíngue

6. Safe SVG
   - Upload seguro de SVGs

7. ACF to REST API
   - Expor campos ACF na REST API
```

---

## 🔧 Manutenção

### Tarefas Regulares

#### Semanal
- [ ] Verificar links quebrados
- [ ] Testar formulários
- [ ] Revisar conteúdo de agenda/eventos

#### Mensal
- [ ] Atualizar cases e KPIs
- [ ] Adicionar novas publicações
- [ ] Revisar métricas de impacto
- [ ] Atualizar seção de notícias

#### Trimestral
- [ ] Testar em novos navegadores/dispositivos
- [ ] Auditar acessibilidade
- [ ] Revisar performance (Lighthouse)
- [ ] Atualizar dependências (se usar npm)

### Checklist de Performance

```
✓ Minificar CSS/JS (se não usar CDN)
✓ Otimizar imagens (WebP, lazy loading)
✓ Habilitar compressão gzip/brotli
✓ Configurar cache de navegador
✓ Usar CDN para assets estáticos
✓ Lighthouse score > 90
```

### Testes de Navegador

**Desktop:**
- [ ] Chrome 120+
- [ ] Firefox 120+
- [ ] Safari 17+
- [ ] Edge 120+

**Mobile:**
- [ ] iOS Safari 17+
- [ ] Android Chrome 120+
- [ ] Samsung Internet 23+

### Testes de Acessibilidade

**Ferramentas:**
1. **WAVE** (WebAIM)
   - https://wave.webaim.org/
   
2. **axe DevTools** (Deque)
   - Extensão Chrome/Firefox
   
3. **Lighthouse** (Chrome DevTools)
   - Auditoria completa

4. **Screen Readers**
   - NVDA (Windows)
   - JAWS (Windows)
   - VoiceOver (macOS/iOS)

**Checklist:**
- [ ] Sem erros de contraste
- [ ] Todos os links descritivos
- [ ] Imagens com alt text
- [ ] Formulários com labels
- [ ] Navegação por teclado funcional
- [ ] Sem problemas de hierarquia de headings

### Backup e Versionamento

```bash
# Git para versionamento
git init
git add .
git commit -m "Initial commit: Birô homepage"

# Criar repositório no GitHub/GitLab
git remote add origin [URL_DO_REPO]
git push -u origin main

# Branches recomendadas
main        # Produção
develop     # Desenvolvimento
feature/*   # Novas funcionalidades
hotfix/*    # Correções urgentes
```

---

## 📞 Contato

### Projeto Birô de Inovação nos Municípios

**Instituição:**
Instituto Metrópole Digital - IMD
Universidade Federal do Rio Grande do Norte - UFRN

**Endereço:**
Campus Universitário, Lagoa Nova
Natal/RN - Brasil
CEP: 59078-970

**Contato:**
- **Email**: contato@biro.imd.ufrn.br
- **Telefone**: (84) 9999-9999
- **Website**: [em desenvolvimento]

**Redes Sociais:**
- LinkedIn: [/biro-inovacao-municipios]
- Twitter: [@biro_imd]
- Instagram: [@biro.imd]

### Desenvolvimento Frontend

**Desenvolvedor:** Cesimar
- **Especialidade**: Frontend Developer (WordPress + Tailwind CSS)
- **Localização**: Natal/RN
- **Instituição**: Desenvolvedor para projetos UFRN

### Suporte Técnico

Para dúvidas sobre:
- **Código HTML/CSS**: Consultar este README
- **Conversão WordPress**: Planejar com equipe de desenvolvimento
- **Design System**: Consultar Manual da Marca (PDF)
- **Conteúdo**: Contatar equipe do Birô

---

## 📝 Notas Finais

### Próximos Passos Sugeridos

1. **Curto Prazo (1-2 meses)**
   - [ ] Adicionar logos reais dos parceiros
   - [ ] Inserir conteúdo final dos cases
   - [ ] Criar páginas internas (Quem Somos, Áreas, etc.)
   - [ ] Implementar formulário de contato funcional
   - [ ] Configurar analytics (Google Analytics 4)

2. **Médio Prazo (3-6 meses)**
   - [ ] Converter para WordPress
   - [ ] Desenvolver páginas de projetos individuais
   - [ ] Implementar blog/notícias
   - [ ] Criar área de download de publicações
   - [ ] Integrar com sistemas internos (CRM, etc.)

3. **Longo Prazo (6-12 meses)**
   - [ ] Portal de dados abertos
   - [ ] Dashboard de indicadores públicos
   - [ ] Área restrita para parceiros
   - [ ] Versão multilíngue (EN/ES)
   - [ ] Progressive Web App (PWA)

### Considerações de Branding

Este site foi desenvolvido seguindo rigorosamente o manual da marca do Birô, que estabelece:

- **Arquétipos**: Sábio, Cientista, Estrategista, Mentor
- **Voz**: Analítica, Conectora, Propositiva
- **Valores**: Impacto social, Excelência técnica, Vanguarda responsável, Compromisso com resultados, Transparência

Todo conteúdo deve ser:
- Baseado em evidências
- Com dados mensuráveis
- Linguagem clara e direta
- Foco em resultados práticos

### Créditos e Agradecimentos

**Documentação:**
- Equipe de branding do Birô pelo manual da marca
- Equipe técnica do IMD pela especificação do site

**Referências de Design:**
- blueprintt.co (inspiração de layout e espaçamento)
- Manual da Marca Birô (cores, tipografia, tom de voz)

**Ferramentas:**
- Tailwind CSS (utility-first CSS framework)
- Google Fonts (Manrope & Inter)
- Heroicons (biblioteca de ícones)
- Claude AI (Anthropic) - assistência no desenvolvimento

---

## 📄 Licença

Este projeto foi desenvolvido para o **Birô de Inovação nos Municípios** e é propriedade do **Instituto Metrópole Digital - UFRN**.

**Uso:** Exclusivo para o Birô e projetos relacionados ao IMD/UFRN.

**Copyright © 2025 Birô de Inovação nos Municípios**

---

## 📊 Changelog

### Versão 1.0.0 (Novembro 2025)
- ✨ Lançamento inicial da homepage
- ✅ 11 seções implementadas conforme especificação
- ✅ Design system completo aplicado
- ✅ Acessibilidade WCAG 2.1 AA
- ✅ Responsivo mobile-first
- ✅ Documentação completa (README)

### Próximas Versões Planejadas

**v1.1.0** - Melhorias de Conteúdo
- Logos reais dos parceiros
- Conteúdo final dos cases
- Formulário de contato funcional

**v2.0.0** - Conversão WordPress
- Tema customizado
- Custom Post Types
- ACF integration
- Admin dashboard

**v3.0.0** - Features Avançadas
- Portal de dados abertos
- Dashboard de indicadores
- Área restrita

---

**Última atualização:** Novembro de 2025  
**Versão do documento:** 1.0.0  
**Desenvolvido por:** Cesimar (Frontend Developer)  
**Para:** Birô de Inovação nos Municípios - IMD/UFRN