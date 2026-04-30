<?php
/**
 * Template Name: Página Inicial
 * Renderiza o layout da home page integrado com as entidades dinâmicas.
 */
get_header(); ?>

<main id="main-content">
    
    <!-- Seção Hero: Invoca o Template Part com métricas ativas -->
    <?php
    get_template_part('template-parts/section-hero', null, array(
        'title'        => 'Tecnologia que transforma cidades — com prazos e métricas à vista.',
        'description'  => 'Conectamos tecnologia, método e gestão pública para melhorar serviços nas cidades. Trabalhamos com prazos, métricas e impacto visível.',
        'show_metrics' => true,
        'badge'        => ''
    ));
    ?>

    <!-- Seção: Metodologia / 3 Pilares -->
    <section id="quem-somos" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mb-16">
                <h2 class="text-4xl lg:text-4xl font-heading font-bold text-blue-900 mb-6">
                    De dados a decisões — e de decisões à entrega
                </h2>
                <p class="text-xl text-neutral leading-relaxed">
                    Nossa metodologia conecta três pilares essenciais para transformar tecnologia em impacto real nas cidades.
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-gradient-to-br from-blue-50 to-white p-8 rounded-2xl border border-blue-100 hover-lift">
                    <div class="w-16 h-16 bg-primary/10 rounded-xl flex items-center justify-center mb-6 text-2xl" aria-hidden="true">📊</div>
                    <h3 class="text-2xl font-heading font-bold text-primary mb-4">Diagnóstico</h3>
                    <p class="text-neutral mb-6 leading-relaxed">Estabelecemos linha de base com dados confiáveis, mapeamento de processos e identificação de gargalos críticos.</p>
                </div>
                <div class="bg-gradient-to-br from-cyan-50 to-white p-8 rounded-2xl border border-cyan-100 hover-lift">
                    <div class="w-16 h-16 bg-accent-cyan/10 rounded-xl flex items-center justify-center mb-6 text-2xl" aria-hidden="true">⚙️</div>
                    <h3 class="text-2xl font-heading font-bold text-accent-cyan mb-4">Solução</h3>
                    <p class="text-neutral mb-6 leading-relaxed">Desenvolvemos arquitetura técnica, integrações seguras e interfaces centradas no usuário final.</p>
                </div>
                <div class="bg-gradient-to-br from-green-50 to-white p-8 rounded-2xl border border-green-100 hover-lift">
                    <div class="w-16 h-16 bg-accent-green/10 rounded-xl flex items-center justify-center mb-6 text-2xl" aria-hidden="true">🚀</div>
                    <h3 class="text-2xl font-heading font-bold text-accent-green mb-4">Implementação</h3>
                    <p class="text-neutral mb-6 leading-relaxed">Garantimos governança, capacitação das equipes, documentação completa e acompanhamento de resultados.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Seção: Projetos em Destaque (Query CPT Iniciativas) -->
    <section id="iniciativas" class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mb-16">
                <h2 class="text-4xl lg:text-5xl font-heading font-bold text-primary mb-6">
                    Projetos em destaque
                </h2>
                <p class="text-xl text-neutral leading-relaxed">
                    Resultados mensuráveis que transformaram a gestão pública em municípios do Nordeste.
                </p>
            </div>

            <div class="grid md:grid-cols-2 gap-8">
                <?php
                // Loop: Últimos 4 projetos
                $args_projetos = array(
                    'post_type'      => 'iniciativas',
                    'posts_per_page' => 4,
                    'orderby'        => 'date',
                    'order'          => 'DESC'
                );
                $query_projetos = new WP_Query($args_projetos);

                if ($query_projetos->have_posts()) :
                    while ($query_projetos->have_posts()) : $query_projetos->the_post();
                        // Renderização isolada do componente
                        get_template_part('template-parts/cards/card', 'projeto');
                    endwhile;
                    wp_reset_postdata();
                else :
                    echo '<p class="text-neutral">Nenhum projeto encontrado no momento.</p>';
                endif;
                ?>
            </div>
            
            <div class="mt-12 text-center">
                <a href="<?php echo esc_url(get_post_type_archive_link('iniciativas')); ?>" class="inline-flex items-center text-primary font-heading font-semibold hover:text-primary/80 transition-colors group">
                    Ver todos os projetos
                    <span aria-hidden="true" class="ml-2 group-hover:translate-x-1 transition-transform">→</span>
                </a>
            </div>
        </div>
    </section>

    <!-- CTA Final -->
    <?php
    get_template_part('template-parts/section-cta', null, array(
        'title'    => 'Vamos ao diagnóstico?',
        'desc'     => 'Agende uma conversa sem compromisso. Em 90 minutos, mapeamos desafios, priorizamos ações e apresentamos cenários de ROI.',
        'btn1_txt' => 'Agendar diagnóstico',
        'btn1_url' => home_url('/contato#diagnostico'),
        'btn2_txt' => '(84) 9999-9999',
        'btn2_url' => 'tel:+558499999999'
    ));
    ?>

</main>

<?php get_footer(); ?>