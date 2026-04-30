<?php
/**
 * Single: Detalhes do Custom Post Type "Iniciativas"
 */
get_header();

while (have_posts()) : the_post();
    $post_id = get_the_ID();

    // Extração de Metadados
    $municipio    = get_post_meta($post_id, '_proj_municipio', true);
    $periodo      = get_post_meta($post_id, '_proj_periodo', true);
    $investimento = get_post_meta($post_id, '_proj_investimento', true);
    $populacao    = get_post_meta($post_id, '_proj_populacao', true);
    $tecnologias_string = get_post_meta($post_id, '_proj_tecnologias', true);
    $tecnologias  = $tecnologias_string ? array_map('trim', explode(',', $tecnologias_string)) : [];

    // Taxonomias
    $categorias   = get_the_terms($post_id, 'categoria_projeto');
    $cat_nome     = ($categorias && !is_wp_error($categorias)) ? $categorias[0]->name : 'Projeto';
    $status_terms = get_the_terms($post_id, 'status_projeto');
    $status_nome  = ($status_terms && !is_wp_error($status_terms)) ? $status_terms[0]->name : '';
?>

<main id="main-content">
    <!-- Project Hero -->
    <section class="relative overflow-hidden grid-bg">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-50 via-white to-cyan-50 gradient-animate"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-24">
            <nav class="mb-8 fade-in-up" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-2 text-sm">
                    <li><a href="<?php echo esc_url(home_url('/')); ?>" class="text-neutral hover:text-primary transition-colors">Início</a></li>
                    <li><span class="text-neutral/40">/</span></li>
                    <li><a href="<?php echo esc_url(get_post_type_archive_link('iniciativas')); ?>" class="text-neutral hover:text-primary transition-colors">Iniciativas</a></li>
                    <li><span class="text-neutral/40">/</span></li>
                    <li><span class="text-primary font-medium"><?php the_title(); ?></span></li>
                </ol>
            </nav>

            <div class="grid lg:grid-cols-5 gap-12 items-start">
                <div class="lg:col-span-3">
                    <div class="flex flex-wrap items-center gap-3 mb-6 fade-in-up delay-100">
                        <span class="inline-flex items-center px-4 py-2 bg-primary/10 text-primary text-sm font-semibold rounded-full">
                            <?php echo esc_html($cat_nome); ?>
                        </span>
                        <?php if ($status_nome) : ?>
                        <span class="inline-flex items-center px-4 py-2 bg-green-100 text-green-700 text-sm font-semibold rounded-full">
                            <?php echo esc_html($status_nome); ?>
                        </span>
                        <?php endif; ?>
                    </div>

                    <h1 class="text-5xl lg:text-6xl font-heading font-bold text-primary leading-tight mb-6 fade-in-up delay-200">
                        <?php the_title(); ?>
                    </h1>

                    <div class="text-xl text-neutral leading-relaxed mb-8 fade-in-up delay-300">
                        <?php the_excerpt(); ?>
                    </div>

                    <?php if (!empty($tecnologias)) : ?>
                    <div class="flex flex-wrap gap-2 fade-in-up delay-400">
                        <?php foreach($tecnologias as $tech) : ?>
                            <span class="px-4 py-2 bg-blue-100 text-blue-700 text-sm font-medium rounded-full"><?php echo esc_html($tech); ?></span>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Info Card -->
                <div class="lg:col-span-2">
                    <div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-2xl fade-in-up delay-400">
                        <h3 class="font-heading font-bold text-primary mb-6 text-xl">Informações do Projeto</h3>
                        <div class="space-y-4">
                            <?php if ($municipio) : ?>
                            <div class="flex items-center gap-3 text-sm">
                                <span class="w-5 h-5 text-accent-orange flex-shrink-0" aria-hidden="true">📍</span>
                                <div><div class="font-semibold text-neutral">Município</div><div class="text-primary"><?php echo esc_html($municipio); ?></div></div>
                            </div>
                            <?php endif; ?>
                            
                            <?php if ($periodo) : ?>
                            <div class="flex items-center gap-3 text-sm">
                                <span class="w-5 h-5 text-accent-orange flex-shrink-0" aria-hidden="true">📅</span>
                                <div><div class="font-semibold text-neutral">Período</div><div class="text-primary"><?php echo esc_html($periodo); ?></div></div>
                            </div>
                            <?php endif; ?>

                            <?php if ($investimento) : ?>
                            <div class="flex items-center gap-3 text-sm">
                                <span class="w-5 h-5 text-accent-orange flex-shrink-0" aria-hidden="true">💰</span>
                                <div><div class="font-semibold text-neutral">Investimento</div><div class="text-primary"><?php echo esc_html($investimento); ?></div></div>
                            </div>
                            <?php endif; ?>

                            <?php if ($populacao) : ?>
                            <div class="flex items-center gap-3 text-sm">
                                <span class="w-5 h-5 text-accent-orange flex-shrink-0" aria-hidden="true">👥</span>
                                <div><div class="font-semibold text-neutral">População Impactada</div><div class="text-primary"><?php echo esc_html($populacao); ?></div></div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- KPIs Section (Dinâmico via Metaboxes) -->
    <?php 
    $has_kpis = false;
    for ($i = 1; $i <= 4; $i++) { if (get_post_meta($post_id, "_proj_kpi_{$i}_val", true)) { $has_kpis = true; break; } }
    if ($has_kpis) : 
    ?>
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl lg:text-4xl font-heading font-bold text-primary mb-12 text-center">Resultados Mensuráveis</h2>
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <?php 
                $kpi_colors = ['blue', 'cyan', 'green', 'orange'];
                for ($i = 1; $i <= 4; $i++) :
                    $val = get_post_meta($post_id, "_proj_kpi_{$i}_val", true);
                    $lbl = get_post_meta($post_id, "_proj_kpi_{$i}_lbl", true);
                    if ($val) :
                        $color = $kpi_colors[$i-1];
                ?>
                <div class="bg-gradient-to-br from-<?php echo esc_attr($color); ?>-50 to-white p-8 rounded-2xl border border-<?php echo esc_attr($color); ?>-100 hover-lift">
                    <div class="text-5xl font-heading font-bold text-<?php echo $color === 'blue' ? 'primary' : 'accent-'.$color; ?> mb-2"><?php echo esc_html($val); ?></div>
                    <div class="font-semibold text-neutral"><?php echo esc_html($lbl); ?></div>
                </div>
                <?php endif; endfor; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Project Content (Gutenberg / Editor) -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="prose prose-lg max-w-none text-neutral">
                <?php the_content(); ?>
            </div>
        </div>
    </section>

</main>
<?php endwhile; get_footer(); ?>