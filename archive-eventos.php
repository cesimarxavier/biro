<?php
/**
 * Archive: Listagem do Custom Post Type "Eventos"
 */
get_header(); 

// Variáveis para estatísticas da Hero
$total_eventos = wp_count_posts('eventos')->publish;
// Para simplificar a contagem de "próximos" e "realizados", podemos usar meta_queries ou assumir valores estáticos via Customizer se a performance for crítica.
?>

<main id="main-content">
    
    <!-- Hero Section -->
    <?php
    get_template_part('template-parts/section-hero', null, array(
        'badge'        => 'Eventos & Agenda',
        'title'        => 'Participe dos eventos de inovação pública',
        'description'  => 'Workshops, palestras, conferências e encontros promovidos pelo Birô. Conecte-se com gestores, pesquisadores e especialistas em transformação digital.',
        'show_metrics' => false // Usaremos métricas específicas de eventos abaixo
    ));
    ?>

    <!-- Métricas Específicas de Eventos (Injetadas após o Hero padrão) -->
    <section class="bg-gradient-to-br from-blue-50 via-white to-cyan-50 -mt-8 pb-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 fade-in-up delay-400">
                <div>
                    <div class="text-4xl font-heading font-bold text-primary mb-1"><?php echo get_theme_mod('evt_metric_proximos', '3'); ?></div>
                    <div class="text-sm text-neutral">Próximos Eventos</div>
                </div>
                <div>
                    <div class="text-4xl font-heading font-bold text-accent-green mb-1"><?php echo get_theme_mod('evt_metric_realizados', '28'); ?></div>
                    <div class="text-sm text-neutral">Eventos Realizados</div>
                </div>
                <div>
                    <div class="text-4xl font-heading font-bold text-accent-cyan mb-1"><?php echo get_theme_mod('evt_metric_participantes', '2.4k'); ?></div>
                    <div class="text-sm text-neutral">Participantes</div>
                </div>
                <div>
                    <div class="text-4xl font-heading font-bold text-accent-orange mb-1"><?php echo get_theme_mod('evt_metric_municipios', '15'); ?></div>
                    <div class="text-sm text-neutral">Municípios Alcançados</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sistema de Filtros (Client-Side) -->
    <section class="py-8 bg-white border-b border-gray-200 sticky top-20 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Tabs de Status -->
            <div class="flex items-center justify-center gap-2 mb-6 border-b border-gray-200">
                <button class="tab-button active px-6 py-3 text-sm font-semibold" data-tab="todos">Todos os Eventos</button>
                <button class="tab-button px-6 py-3 text-sm font-semibold text-neutral hover:text-primary" data-tab="proximos">Próximos</button>
                <button class="tab-button px-6 py-3 text-sm font-semibold text-neutral hover:text-primary" data-tab="passados">Realizados</button>
            </div>

            <!-- Busca e Filtros Dropdown -->
            <div class="flex flex-wrap items-center gap-4 mb-4">
                <div class="flex-1 min-w-[300px]">
                    <div class="relative">
                        <input type="text" id="search-input" placeholder="Buscar eventos..." class="w-full pl-10 pr-4 py-3 rounded-lg border-2 border-gray-200 focus:border-primary text-sm transition-all" aria-label="Buscar eventos">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-neutral/40" aria-hidden="true">🔍</span>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <!-- Componente Dropdown Tipo -->
                    <div class="relative filter-dropdown">
                        <button class="filter-dropdown-btn flex items-center gap-2 px-4 py-3 bg-white border-2 border-gray-200 rounded-lg hover:border-primary text-sm font-medium text-neutral" data-dropdown="type">
                            Tipo de Evento ▾
                        </button>
                        <div class="filter-dropdown-menu hidden absolute top-full left-0 mt-2 w-64 bg-white rounded-lg shadow-xl border border-gray-200 p-3 z-50">
                            <?php
                            $tipos = get_terms(['taxonomy' => 'tipo_evento', 'hide_empty' => true]);
                            if (!is_wp_error($tipos) && !empty($tipos)) {
                                foreach ($tipos as $tipo) {
                                    echo '<label class="flex items-center gap-3 p-2 hover:bg-gray-50 rounded-lg cursor-pointer">';
                                    echo '<input type="checkbox" class="filter-checkbox text-primary rounded" data-filter-type="type" data-filter-value="' . esc_attr($tipo->slug) . '" data-filter-label="' . esc_attr($tipo->name) . '">';
                                    echo '<span class="text-sm text-neutral">' . esc_html($tipo->name) . '</span></label>';
                                }
                            }
                            ?>
                        </div>
                    </div>

                    <!-- Componente Dropdown Participação -->
                    <div class="relative filter-dropdown">
                        <button class="filter-dropdown-btn flex items-center gap-2 px-4 py-3 bg-white border-2 border-gray-200 rounded-lg hover:border-primary text-sm font-medium text-neutral" data-dropdown="role">
                            Participação ▾
                        </button>
                        <div class="filter-dropdown-menu hidden absolute top-full left-0 mt-2 w-64 bg-white rounded-lg shadow-xl border border-gray-200 p-3 z-50">
                            <?php
                            $papeis = get_terms(['taxonomy' => 'participacao', 'hide_empty' => true]);
                            if (!is_wp_error($papeis) && !empty($papeis)) {
                                foreach ($papeis as $papel) {
                                    echo '<label class="flex items-center gap-3 p-2 hover:bg-gray-50 rounded-lg cursor-pointer">';
                                    echo '<input type="checkbox" class="filter-checkbox text-primary rounded" data-filter-type="role" data-filter-value="' . esc_attr($papel->slug) . '" data-filter-label="' . esc_attr($papel->name) . '">';
                                    echo '<span class="text-sm text-neutral">' . esc_html($papel->name) . '</span></label>';
                                }
                            }
                            ?>
                        </div>
                    </div>
                </div>

                <div class="ml-auto">
                    <span class="text-sm font-semibold results-counter" id="results-counter"><?php echo $total_eventos; ?> eventos</span>
                </div>
            </div>

            <!-- Active Filters Row (Alimentado via JS) -->
            <div id="active-filters-row" class="hidden pt-4 border-t border-gray-100">
                <div class="flex items-center gap-3 flex-wrap">
                    <span class="text-sm font-semibold text-neutral">Filtros ativos:</span>
                    <div id="active-filters-container" class="flex items-center gap-2 flex-wrap"></div>
                    <button id="clear-all-filters" class="text-sm text-primary hover:underline font-medium">Limpar tudo</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Listagem de Eventos -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div id="events-list" class="space-y-6">
                <?php
                // Modificação da Query para ordenar por Meta Data (Data de Início) em vez da data de publicação do Post
                $args_eventos = array(
                    'post_type'      => 'eventos',
                    'posts_per_page' => -1, // Como o filtro é client-side, carregamos todos (ou um limite alto)
                    'meta_key'       => '_evt_data_inicio',
                    'orderby'        => 'meta_value',
                    'order'          => 'DESC' // Exibe os mais recentes no topo (pode ser ajustado via JS depois)
                );
                
                $query_eventos = new WP_Query($args_eventos);

                if ($query_eventos->have_posts()) :
                    while ($query_eventos->have_posts()) : $query_eventos->the_post();
                        get_template_part('template-parts/cards/card', 'evento');
                    endwhile;
                    wp_reset_postdata();
                else :
                    echo '<div id="empty-state" class="text-center py-32">';
                    echo '<h3 class="text-xl font-bold text-neutral mb-2">Nenhum evento encontrado</h3>';
                    echo '</div>';
                endif;
                ?>
            </div>
            
            <!-- Empty state (oculto por padrão, ativado via JS) -->
            <div id="empty-state-js" class="hidden text-center py-32">
                <h3 class="text-xl font-bold text-neutral mb-2">Nenhum evento corresponde aos filtros</h3>
                <p class="text-neutral">Tente ajustar os filtros ou limpar a busca.</p>
            </div>
        </div>
    </section>

    <!-- CTA Final -->
    <?php
    get_template_part('template-parts/section-cta', null, array(
        'title'    => 'Organize um evento conosco',
        'desc'     => 'Leve workshops, palestras e capacitações do Birô para o seu município. Entre em contato e vamos construir juntos um evento de impacto.',
        'btn1_txt' => 'Solicitar Evento',
        'btn1_url' => home_url('/contato#evento'),
        'btn2_txt' => 'Fale Conosco',
        'btn2_url' => home_url('/contato')
    ));
    ?>

</main>

<?php get_footer(); ?>