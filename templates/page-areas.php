<?php
/**
 * Template Name: Áreas de Atuação
 */
get_header(); ?>

<main id="main-content">
    
    <!-- Hero Modular -->
    <?php
    get_template_part('template-parts/section-hero', null, array(
        'title'        => 'Transformando desafios urbanos em soluções mensuráveis',
        'description'  => 'Quatro frentes estratégicas onde aplicamos tecnologia, método e governança para gerar impacto real nas cidades.',
        'show_metrics' => false
    ));
    ?>

    <!-- Navegação Interna Rápida -->
    <section class="py-8 bg-white border-b border-gray-200 sticky top-20 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <a href="#cidades-inteligentes" class="p-4 bg-white rounded-xl border border-gray-200 hover:border-primary hover:shadow-lg transition-all text-center">
                    <div class="text-3xl mb-2" aria-hidden="true">🏙️</div>
                    <div class="text-sm font-semibold text-primary">Cidades Inteligentes</div>
                </a>
                <a href="#gestao-territorial" class="p-4 bg-white rounded-xl border border-gray-200 hover:border-accent-cyan hover:shadow-lg transition-all text-center">
                    <div class="text-3xl mb-2" aria-hidden="true">🗺️</div>
                    <div class="text-sm font-semibold text-accent-cyan">Gestão Territorial</div>
                </a>
                <a href="#dados-publicos" class="p-4 bg-white rounded-xl border border-gray-200 hover:border-accent-green hover:shadow-lg transition-all text-center">
                    <div class="text-3xl mb-2" aria-hidden="true">📊</div>
                    <div class="text-sm font-semibold text-accent-green">Dados Públicos</div>
                </a>
                <a href="#plataformas-digitais" class="p-4 bg-white rounded-xl border border-gray-200 hover:border-accent-orange hover:shadow-lg transition-all text-center">
                    <div class="text-3xl mb-2" aria-hidden="true">📱</div>
                    <div class="text-sm font-semibold text-accent-orange">Plataformas Digitais</div>
                </a>
            </div>
        </div>
    </section>

    <!-- Área 1: Cidades Inteligentes -->
    <section id="cidades-inteligentes" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12 items-center mb-16">
                <div>
                    <div class="inline-flex items-center px-4 py-2 bg-primary/10 text-primary text-sm font-semibold rounded-full mb-6">Área 01</div>
                    <h2 class="text-4xl lg:text-5xl font-heading font-bold text-primary mb-6">Cidades Inteligentes</h2>
                    <p class="text-xl text-neutral leading-relaxed mb-8">
                        Integramos sensores, IoT e sistemas de monitoramento para criar infraestruturas urbanas conectadas que geram dados em tempo real para decisões mais rápidas e precisas.
                    </p>
                    <div class="space-y-4">
                        <div class="flex items-start gap-4">
                            <div class="flex-shrink-0 w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center text-primary" aria-hidden="true">🚌</div>
                            <div>
                                <h3 class="font-heading font-bold text-primary mb-1">Mobilidade Urbana</h3>
                                <p class="text-neutral text-sm">Monitoramento de tráfego, transporte público inteligente e gestão de estacionamentos.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Box de Desafio e Solução -->
                <div class="bg-gradient-to-br from-blue-50 to-white p-8 rounded-2xl border border-blue-100">
                    <h3 class="text-2xl font-heading font-bold text-primary mb-6">Desafio típico</h3>
                    <div class="p-6 bg-white rounded-xl border border-gray-200 mb-6">
                        <p class="text-neutral leading-relaxed italic">"Temos sensores de tráfego, câmeras de monitoramento e dados de GPS dos ônibus, mas cada sistema opera de forma isolada."</p>
                    </div>
                    <h4 class="font-heading font-bold text-primary mb-4">Nossa solução</h4>
                    <ul class="space-y-3">
                        <li class="flex items-start gap-3"><span class="data-dot mt-2"></span><span class="text-neutral text-sm">Plataforma centralizada integradora</span></li>
                        <li class="flex items-start gap-3"><span class="data-dot mt-2"></span><span class="text-neutral text-sm">Dashboard em tempo real com alertas</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Adicionar seções para Gestão Territorial, Dados Públicos e Plataformas Digitais seguindo o padrão acima... -->

    <!-- Metodologia Comum -->
    <section class="py-24 bg-gray-50 border-t border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mx-auto text-center mb-16">
                <h2 class="text-4xl lg:text-5xl font-heading font-bold text-primary mb-6">Metodologia comum a todas as áreas</h2>
                <p class="text-xl text-neutral leading-relaxed">Independente da área, seguimos sempre o mesmo método rigoroso: diagnóstico, solução e implementação com métricas claras.</p>
            </div>
            <!-- Grid de Metodologia -->
        </div>
    </section>

    <!-- CTA Final -->
    <?php
    get_template_part('template-parts/section-cta', null, array(
        'title'    => 'Qual área faz mais sentido para o seu município?',
        'desc'     => 'Agende um diagnóstico gratuito de 90 minutos. Identificamos desafios, priorizamos ações e apresentamos cenários de ROI específicos para sua realidade.',
        'btn1_txt' => 'Agendar diagnóstico gratuito',
        'btn1_url' => home_url('/contato#diagnostico'),
        'btn2_txt' => 'Ver projetos realizados',
        'btn2_url' => get_post_type_archive_link('iniciativas')
    ));
    ?>

</main>

<?php get_footer(); ?>