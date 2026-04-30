<?php
/**
 * Archive: Listagem do Custom Post Type "Publicacoes" e Agregação de Dados Abertos/Pesquisadores
 */
get_header(); ?>

<main id="main-content">
    <!-- Hero Section -->
    <section class="relative overflow-hidden grid-bg">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-50 via-purple-50 to-pink-50 gradient-animate"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28">
            <nav class="mb-8 fade-in-up" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-2 text-sm">
                    <li><a href="<?php echo esc_url(home_url('/')); ?>" class="text-neutral hover:text-primary transition-colors">Início</a></li>
                    <li><span class="text-neutral/40">/</span></li>
                    <li><span class="text-primary font-medium">Publicações & Dados</span></li>
                </ol>
            </nav>
            <div class="max-w-4xl">
                <div class="inline-flex items-center px-4 py-2 bg-primary/10 text-primary text-sm font-semibold rounded-full mb-6 fade-in-up delay-100">Conhecimento Aberto</div>
                <h1 class="text-5xl lg:text-6xl font-heading font-bold text-primary leading-tight mb-6 fade-in-up delay-200">Ciência aberta para transformar gestão pública</h1>
                <p class="text-xl lg:text-2xl text-neutral leading-relaxed mb-10 fade-in-up delay-300">Acesse publicações científicas, datasets públicos e conecte-se com pesquisadores especialistas que produzem evidências para inovação municipal.</p>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 fade-in-up delay-400">
                    <div><div class="text-4xl font-heading font-bold text-primary mb-1">280+</div><div class="text-sm text-neutral">Publicações</div></div>
                    <div><div class="text-4xl font-heading font-bold text-accent-purple mb-1">42</div><div class="text-sm text-neutral">Pesquisadores</div></div>
                    <div><div class="text-4xl font-heading font-bold text-accent-pink mb-1">65</div><div class="text-sm text-neutral">Datasets</div></div>
                    <div><div class="text-4xl font-heading font-bold text-accent-cyan mb-1">1.2k</div><div class="text-sm text-neutral">Citações</div></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Search & Filters Section -->
    <section class="py-12 bg-white border-b border-gray-200 sticky top-20 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-6">
                <div class="relative max-w-3xl mx-auto">
                    <input type="text" id="search-input" placeholder="Buscar por título, autor, palavra-chave ou área de pesquisa..." class="search-input w-full px-6 py-4 pr-14 rounded-2xl border-2 border-gray-200 focus:border-primary focus:ring-4 focus:ring-primary/10 text-lg">
                </div>
            </div>
            <!-- Tab Navigation -->
            <div class="flex items-center justify-center gap-2 mb-6 border-b border-gray-200">
                <button class="tab-button active px-6 py-3 text-sm font-semibold transition-colors" data-tab="publicacoes-content">Publicações</button>
                <button class="tab-button px-6 py-3 text-sm font-semibold text-neutral hover:text-primary transition-colors" data-tab="pesquisadores-content">Pesquisadores</button>
                <button class="tab-button px-6 py-3 text-sm font-semibold text-neutral hover:text-primary transition-colors" data-tab="datasets-content">Dados Abertos</button>
            </div>
            <!-- Filters -->
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="text-sm font-semibold text-neutral">Filtrar por:</span>
                    <button class="filter-chip active px-4 py-2 text-sm font-semibold rounded-full border border-gray-300 hover:border-primary transition-all" data-filter="all">Todos</button>
                    <button class="filter-chip px-4 py-2 text-sm font-semibold rounded-full border border-gray-300 hover:border-primary transition-all" data-filter="artigo-cientifico">Artigos</button>
                    <button class="filter-chip px-4 py-2 text-sm font-semibold rounded-full border border-gray-300 hover:border-primary transition-all" data-filter="relatorio-tecnico">Relatórios</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Content Sections -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Secção 1: Publicações -->
            <div id="publicacoes-content" class="content-section active">
                <div class="grid lg:grid-cols-3 gap-8">
                    <?php
                    $args_pub = array(
                        'post_type'      => 'publicacoes',
                        'posts_per_page' => -1,
                        'tax_query'      => array(
                            array('taxonomy' => 'tipo_publicacao', 'field' => 'slug', 'terms' => 'dataset-aberto', 'operator' => 'NOT IN')
                        )
                    );
                    $query_pub = new WP_Query($args_pub);
                    if ($query_pub->have_posts()) : while ($query_pub->have_posts()) : $query_pub->the_post();
                        get_template_part('template-parts/cards/card', 'publicacao');
                    endwhile; wp_reset_postdata(); else :
                        echo '<p class="text-neutral">Nenhuma publicação encontrada.</p>';
                    endif;
                    ?>
                </div>
            </div>

            <!-- Secção 2: Pesquisadores (CPT Equipa) -->
            <div id="pesquisadores-content" class="content-section">
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <?php
                    $args_eqp = array('post_type' => 'equipa', 'posts_per_page' => -1);
                    $query_eqp = new WP_Query($args_eqp);
                    if ($query_eqp->have_posts()) : while ($query_eqp->have_posts()) : $query_eqp->the_post();
                        get_template_part('template-parts/cards/card', 'equipa');
                    endwhile; wp_reset_postdata(); endif;
                    ?>
                </div>
            </div>

            <!-- Secção 3: Dados Abertos (Datasets) -->
            <div id="datasets-content" class="content-section">
                <div class="grid lg:grid-cols-2 gap-8">
                    <?php
                    $args_data = array(
                        'post_type'      => 'publicacoes',
                        'posts_per_page' => -1,
                        'tax_query'      => array(
                            array('taxonomy' => 'tipo_publicacao', 'field' => 'slug', 'terms' => 'dataset-aberto')
                        )
                    );
                    $query_data = new WP_Query($args_data);
                    if ($query_data->have_posts()) : while ($query_data->have_posts()) : $query_data->the_post();
                        get_template_part('template-parts/cards/card', 'dataset');
                    endwhile; wp_reset_postdata(); else :
                        echo '<p class="text-neutral">Nenhum dataset encontrado.</p>';
                    endif;
                    ?>
                </div>
            </div>
            
        </div>
    </section>
</main>
<?php get_footer(); ?>