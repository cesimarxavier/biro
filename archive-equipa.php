<?php
/**
 * Archive: Listagem do Custom Post Type "Equipa"
 */
get_header(); 

$total_pesquisadores = wp_count_posts('equipa')->publish;
?>

<main id="main-content">
    
    <!-- Hero Section -->
    <?php
    get_template_part('template-parts/section-hero', null, array(
        'badge'        => 'Nossa Equipe',
        'title'        => 'Pesquisadores dedicados à transformação da gestão pública',
        'description'  => 'Conheça os especialistas multidisciplinares que desenvolvem soluções baseadas em evidências para inovação municipal no Brasil.',
        'show_metrics' => false
    ));
    ?>

    <!-- Métricas Específicas da Equipa -->
    <section class="bg-gradient-to-br from-blue-50 via-white to-purple-50 -mt-8 pb-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 fade-in-up delay-400">
                <div>
                    <div class="text-4xl font-heading font-bold text-primary mb-1"><?php echo $total_pesquisadores; ?></div>
                    <div class="text-sm text-neutral">Pesquisadores</div>
                </div>
                <div>
                    <div class="text-4xl font-heading font-bold text-accent-purple mb-1"><?php echo get_theme_mod('eqp_metric_doutores', '18'); ?></div>
                    <div class="text-sm text-neutral">Doutores</div>
                </div>
                <div>
                    <div class="text-4xl font-heading font-bold text-accent-cyan mb-1"><?php echo get_theme_mod('eqp_metric_areas', '12'); ?></div>
                    <div class="text-sm text-neutral">Áreas de Expertise</div>
                </div>
                <div>
                    <div class="text-4xl font-heading font-bold text-accent-green mb-1"><?php echo get_theme_mod('eqp_metric_projetos_ativos', '30+'); ?></div>
                    <div class="text-sm text-neutral">Projetos Ativos</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Search & Filters Section -->
    <section class="py-8 bg-white border-b border-gray-200 sticky top-20 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center gap-4 mb-4">
                
                <div class="flex-1 min-w-[300px]">
                    <div class="relative">
                        <input type="text" id="search-input" placeholder="Buscar pesquisador por nome..." class="search-input w-full pl-10 pr-4 py-3 rounded-lg border-2 border-gray-200 focus:border-primary text-sm" aria-label="Campo de busca">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-neutral/40" aria-hidden="true">🔍</span>
                    </div>
                </div>

                <!-- Dropdown Área de Atuação (Automático via Taxonomia) -->
                <div class="flex items-center gap-3">
                    <div class="relative filter-dropdown">
                        <button class="filter-dropdown-btn flex items-center gap-2 px-4 py-3 bg-white border-2 border-gray-200 rounded-lg hover:border-primary transition-all text-sm font-medium text-neutral" data-dropdown="area">
                            Área de Atuação ▾
                        </button>
                        <div class="filter-dropdown-menu hidden absolute top-full left-0 mt-2 w-64 bg-white rounded-lg shadow-xl border border-gray-200 p-3 z-50">
                            <div class="space-y-2">
                                <?php
                                $areas = get_terms(['taxonomy' => 'area_atuacao', 'hide_empty' => true]);
                                if (!is_wp_error($areas) && !empty($areas)) {
                                    foreach ($areas as $area) {
                                        echo '<label class="flex items-center gap-3 p-2 hover:bg-gray-50 rounded-lg cursor-pointer transition-colors">';
                                        echo '<input type="checkbox" class="filter-checkbox text-primary rounded border-gray-300" data-filter-type="area" data-filter-value="' . esc_attr($area->slug) . '" data-filter-label="' . esc_attr($area->name) . '">';
                                        echo '<span class="text-sm text-neutral">' . esc_html($area->name) . '</span>';
                                        echo '</label>';
                                    }
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="ml-auto">
                    <span class="text-sm font-semibold results-counter" id="results-counter"><?php echo $total_pesquisadores; ?> pesquisadores</span>
                </div>
            </div>

            <div id="active-filters-row" class="hidden pt-4 border-t border-gray-100">
                <div class="flex items-center gap-3 flex-wrap">
                    <span class="text-sm font-semibold text-neutral">Filtros ativos:</span>
                    <div id="active-filters-container" class="flex items-center gap-2 flex-wrap"></div>
                    <button id="clear-all-filters" class="text-sm text-primary hover:underline font-medium">Limpar tudo</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Grid -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div id="team-grid" class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php
                $args_equipa = array(
                    'post_type'      => 'equipa',
                    'posts_per_page' => -1, // Filtro do lado do cliente requer todos os posts no DOM
                    'orderby'        => 'title',
                    'order'          => 'ASC'
                );
                
                $query_equipa = new WP_Query($args_equipa);

                if ($query_equipa->have_posts()) :
                    while ($query_equipa->have_posts()) : $query_equipa->the_post();
                        get_template_part('template-parts/cards/card', 'equipa');
                    endwhile;
                    wp_reset_postdata();
                else :
                    echo '<p class="text-neutral text-center col-span-full">Nenhum pesquisador encontrado.</p>';
                endif;
                ?>
            </div>

            <!-- Empty State JS -->
            <div id="empty-state-js" class="hidden text-center py-32">
                <h3 class="text-xl font-heading font-bold text-neutral mb-2">Nenhum pesquisador encontrado</h3>
                <p class="text-neutral">Tente ajustar os filtros ou buscar por outros termos.</p>
            </div>
        </div>
    </section>

    <!-- CTA Final -->
    <?php
    get_template_part('template-parts/section-cta', null, array(
        'title'    => 'Quer trabalhar conosco?',
        'desc'     => 'Estamos sempre em busca de pesquisadores e especialistas apaixonados por transformar a gestão pública através da tecnologia.',
        'btn1_txt' => 'Ver oportunidades',
        'btn1_url' => home_url('/contato#carreiras'),
        'btn2_txt' => 'Entre em contato',
        'btn2_url' => home_url('/contato')
    ));
    ?>

</main>

<?php get_footer(); ?>