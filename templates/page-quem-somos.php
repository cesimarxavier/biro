<?php
/**
 * Template Name: Quem Somos
 */
get_header(); ?>

<main id="main-content">
    <!-- Hero Section -->
    <section class="relative overflow-hidden grid-bg">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-50 via-white to-cyan-50 gradient-animate"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28">
            <nav class="mb-8 fade-in-up" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-2 text-sm">
                    <li><a href="<?php echo esc_url(home_url('/')); ?>" class="text-neutral hover:text-primary transition-colors">Início</a></li>
                    <li><span class="text-neutral/40">/</span></li>
                    <li><span class="text-primary font-medium">Quem Somos</span></li>
                </ol>
            </nav>
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div>
                    <div class="inline-flex items-center px-4 py-2 bg-primary/10 text-primary text-sm font-semibold rounded-full mb-6 fade-in-up">Sobre o Birô</div>
                    <h1 class="text-5xl lg:text-6xl font-heading font-bold text-primary leading-tight mb-6 fade-in-up delay-100">De dados a decisões — e de decisões à entrega</h1>
                    <p class="text-xl lg:text-2xl text-neutral leading-relaxed fade-in-up delay-200">Somos o catalisador que conecta pesquisa aplicada, tecnologia e gestão pública para transformar cidades através de evidências e método.</p>
                </div>
                <div class="relative fade-in-up delay-300">
                    <div class="absolute inset-0 bg-gradient-to-br from-primary/20 to-accent-cyan/20 rounded-3xl transform rotate-3"></div>
                    <div class="relative bg-white p-8 rounded-2xl border border-gray-200 shadow-2xl">
                        <div class="grid grid-cols-2 gap-6">
                            <div class="text-center p-4 bg-gradient-to-br from-blue-50 to-white rounded-xl">
                                <div class="text-4xl font-heading font-bold text-primary mb-2">2023</div><div class="text-sm text-neutral">Ano de fundação</div>
                            </div>
                            <div class="text-center p-4 bg-gradient-to-br from-cyan-50 to-white rounded-xl">
                                <div class="text-4xl font-heading font-bold text-accent-cyan mb-2">50+</div><div class="text-sm text-neutral">Especialistas</div>
                            </div>
                            <div class="text-center p-4 bg-gradient-to-br from-green-50 to-white rounded-xl">
                                <div class="text-4xl font-heading font-bold text-accent-green mb-2">12</div><div class="text-sm text-neutral">Municípios</div>
                            </div>
                            <div class="text-center p-4 bg-gradient-to-br from-orange-50 to-white rounded-xl">
                                <div class="text-4xl font-heading font-bold text-accent-orange mb-2">30+</div><div class="text-sm text-neutral">Projetos</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Missão, Visão e Propósito -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-3 gap-8">
                <div class="bg-gradient-to-br from-blue-50 to-white p-8 rounded-2xl border border-blue-100 hover-lift">
                    <h2 class="text-2xl font-heading font-bold text-primary mb-4">Missão</h2>
                    <p class="text-neutral leading-relaxed">Transformar cidades com tecnologia aplicada, método e governança, conectando pesquisa à prática para gerar impacto social mensurável.</p>
                </div>
                <div class="bg-gradient-to-br from-cyan-50 to-white p-8 rounded-2xl border border-cyan-100 hover-lift">
                    <h2 class="text-2xl font-heading font-bold text-accent-cyan mb-4">Visão</h2>
                    <p class="text-neutral leading-relaxed">Ser referência regional em inovação pública baseada em evidências no Nordeste em 2 anos, com modelo replicável nacionalmente.</p>
                </div>
                <div class="bg-gradient-to-br from-green-50 to-white p-8 rounded-2xl border border-green-100 hover-lift">
                    <h2 class="text-2xl font-heading font-bold text-accent-green mb-4">Propósito</h2>
                    <p class="text-neutral leading-relaxed">Democratizar acesso à inovação pública de qualidade, eliminando a distância entre conhecimento acadêmico e realidade municipal.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Valores -->
    <section class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mb-16">
                <h2 class="text-4xl lg:text-5xl font-heading font-bold text-primary mb-6">Nossos valores</h2>
                <p class="text-xl text-neutral leading-relaxed">Princípios que guiam cada decisão, projeto e entrega. São o norte do que pesquisamos, ensinamos e colocamos em prática.</p>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Estrutura iterativa dos 6 valores conforme documentação original -->
                <div class="bg-white p-8 rounded-2xl border border-gray-200 hover-lift">
                    <div class="flex items-center gap-4 mb-6"><div class="number-circle bg-primary/10 text-primary">01</div><h3 class="text-xl font-heading font-bold text-primary">Impacto social real</h3></div>
                    <p class="text-neutral leading-relaxed">Cada projeto gera impacto social real, melhorando serviços públicos com resultados mensuráveis e eficácia comprovada, sem ações apenas simbólicas.</p>
                </div>
                <div class="bg-white p-8 rounded-2xl border border-gray-200 hover-lift">
                    <div class="flex items-center gap-4 mb-6"><div class="number-circle bg-accent-cyan/10 text-accent-cyan">02</div><h3 class="text-xl font-heading font-bold text-accent-cyan">Excelência técnica</h3></div>
                    <p class="text-neutral leading-relaxed">Decidir com dados, aplicar métodos rigorosos e garantir segurança e acessibilidade, comprovada pela redução de incidentes e conformidade.</p>
                </div>
                <div class="bg-white p-8 rounded-2xl border border-gray-200 hover-lift">
                    <div class="flex items-center gap-4 mb-6"><div class="number-circle bg-accent-green/10 text-accent-green">03</div><h3 class="text-xl font-heading font-bold text-accent-green">Vanguarda responsável</h3></div>
                    <p class="text-neutral leading-relaxed">Testar novas soluções com critério através de pilotos curtos e avaliação rigorosa, medindo sucesso e retorno, evitando modismos.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Nossa Trajetória (Timeline) -->
    <section class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mb-16">
                <h2 class="text-4xl lg:text-5xl font-heading font-bold text-primary mb-6">Nossa trajetória</h2>
                <p class="text-xl text-neutral leading-relaxed">Do conceito à consolidação: marcos que definiram o Birô como referência em inovação pública baseada em evidências.</p>
            </div>
            <div class="relative">
                <div class="timeline-line hidden md:block"></div>
                <div class="space-y-12">
                    <div class="relative grid md:grid-cols-2 gap-8 items-center">
                        <div class="md:text-right">
                            <div class="inline-block md:block">
                                <span class="inline-flex items-center px-4 py-2 bg-primary/10 text-primary font-heading font-bold text-lg rounded-full mb-4">2023 · Q1</span>
                                <h3 class="text-2xl font-heading font-bold text-primary mb-3">Fundação do Birô</h3>
                                <p class="text-neutral leading-relaxed">Criação oficial do Birô de Inovação nos Municípios no âmbito do IMD/UFRN, com foco em conectar pesquisa aplicada à gestão pública municipal.</p>
                            </div>
                        </div>
                        <div class="timeline-dot border-primary bg-primary"></div>
                        <div></div>
                    </div>
                    <!-- Mais blocos da timeline omitidos por brevidade analítica, seguem o mesmo padrão -->
                </div>
            </div>
        </div>
    </section>

    <!-- Conteúdo Flexível (Gutenberg) -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 prose prose-lg max-w-none text-neutral">
            <?php while (have_posts()) : the_post(); the_content(); endwhile; ?>
        </div>
        <div class="mt-8 text-center">
            <a href="<?php echo esc_url(get_post_type_archive_link('equipa')); ?>" class="inline-flex items-center px-8 py-4 bg-primary text-white font-heading font-bold text-lg rounded-lg hover:bg-primary/90 transition-all hover:shadow-lg">Conheça a equipe completa</a>
        </div>
    </section>
</main>
<?php get_footer(); ?>