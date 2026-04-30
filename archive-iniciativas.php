<?php
/**
 * Archive: Listagem do Custom Post Type "iniciativas"
 */
get_header(); 
?>

<main id="main-content">
    
    <!-- Hero Personalizado para a Rota -->
    <?php
    get_template_part('template-parts/section-hero', null, array(
        'badge'        => 'Projetos Realizados',
        'title'        => 'Resultados mensuráveis que transformam cidades',
        'description'  => 'Conheça os projetos implementados pelo Birô em municípios do Nordeste: cada um com KPIs claros, impacto social real e documentação completa.',
        'show_metrics' => true
    ));
    ?>

    <!-- Sistema de Filtros (Client-Side) -->
    <section class="py-8 bg-white border-b border-gray-200 sticky top-20 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap gap-3 items-center justify-center">
                <button class="filter-button active px-4 py-2 text-sm font-semibold rounded-lg border border-gray-300 hover:border-primary transition-all" data-filter="all">
                    Todos os projetos
                </button>
                <?php
                // Obtém todas as categorias de projeto com instâncias associadas
                $categorias = get_terms(array(
                    'taxonomy'   => 'categoria_projeto',
                    'hide_empty' => true,
                ));
                if (!is_wp_error($categorias) && !empty($categorias)) {
                    foreach ($categorias as $cat) {
                        echo '<button class="filter-button px-4 py-2 text-sm font-semibold rounded-lg border border-gray-300 hover:border-primary transition-all" data-filter="' . esc_attr($cat->slug) . '">';
                        echo esc_html($cat->name);
                        echo '</button>';
                    }
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Grid de Renderização -->
    <section class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div id="projects-grid" class="grid md:grid-cols-2 gap-8">
                <?php
                if (have_posts()) :
                    while (have_posts()) : the_post();
                        // Renderização abstraída: Delegação à lógica do card-projeto
                        get_template_part('template-parts/cards/card', 'projeto');
                    endwhile;
                else :
                    echo '<p class="text-neutral w-full text-center">Nenhum projeto encontrado.</p>';
                endif;
                ?>
            </div>

            <!-- Predefinição semântica caso a seleção do filtro seja nula -->
            <div id="empty-state" class="hidden text-center py-16">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-gray-100 rounded-full mb-6 text-3xl" aria-hidden="true">🔍</div>
                <h3 class="text-xl font-heading font-bold text-neutral mb-2">Nenhum projeto encontrado</h3>
                <p class="text-neutral">Tente selecionar outro filtro para ver mais projetos.</p>
            </div>
            
            <!-- Suporte a paginação nativa (se ultrapassar os posts_per_page definidos no painel admin) -->
            <div class="mt-12">
                <?php the_posts_pagination(array('prev_text' => '←', 'next_text' => '→')); ?>
            </div>
        </div>
    </section>

    <?php
    get_template_part('template-parts/section-cta', null, array(
        'title'    => 'Quer implementar um projeto similar?',
        'desc'     => 'Entre em contato para agendar um diagnóstico gratuito e conhecer como podemos transformar a gestão pública do seu município.',
        'btn1_txt' => 'Agendar diagnóstico gratuito',
        'btn1_url' => home_url('/contato#diagnostico'),
        'btn2_txt' => false // Desativa o segundo botão
    ));
    ?>

</main>

<?php get_footer(); ?>