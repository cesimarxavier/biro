<?php
/**
 * Template Part: Card do Custom Post Type "Iniciativas"
 * Requer contexto The Loop
 */

$municipio = get_post_meta(get_the_ID(), '_proj_municipio', true);
$periodo = get_post_meta(get_the_ID(), '_proj_periodo', true);
$tecnologias_string = get_post_meta(get_the_ID(), '_proj_tecnologias', true);
$tecnologias = array_map('trim', explode(',', $tecnologias_string));

// Taxonomias
$categorias = get_the_terms(get_the_ID(), 'categoria_projeto');
$categoria_nome = $categorias && !is_wp_error($categorias) ? $categorias[0]->name : 'Geral';
$categoria_slug = $categorias && !is_wp_error($categorias) ? $categorias[0]->slug : 'all';

$status_terms = get_the_terms(get_the_ID(), 'status_projeto');
$status = $status_terms && !is_wp_error($status_terms) ? $status_terms[0]->name : '';

// Renderização dinâmica de cores baseada no slug da categoria
$cat_colors = array(
    'cidades-inteligentes' => 'blue',
    'gestao-territorial'   => 'cyan',
    'dados-publicos'       => 'green',
    'plataformas-digitais' => 'orange'
);
$color_prefix = array_key_exists($categoria_slug, $cat_colors) ? $cat_colors[$categoria_slug] : 'gray';

// Extração de 2 KPIs de demonstração
$kpi1_val = get_post_meta(get_the_ID(), '_proj_kpi_1_val', true);
$kpi1_lbl = get_post_meta(get_the_ID(), '_proj_kpi_1_lbl', true);
$kpi2_val = get_post_meta(get_the_ID(), '_proj_kpi_2_val', true);
$kpi2_lbl = get_post_meta(get_the_ID(), '_proj_kpi_2_lbl', true);
?>

<div class="project-card bg-gradient-to-br from-<?php echo esc_attr($color_prefix); ?>-50 via-white to-gray-50 p-8 rounded-2xl border border-gray-200 hover-lift" data-category="<?php echo esc_attr($categoria_slug); ?>">
    
    <div class="flex items-center gap-2 mb-4">
        <span class="inline-flex items-center px-3 py-1 bg-<?php echo esc_attr($color_prefix); ?>-100 text-<?php echo esc_attr($color_prefix); ?>-700 text-xs font-semibold rounded-full">
            <?php echo esc_html($categoria_nome); ?>
        </span>
        <?php if($status): ?>
            <span class="inline-flex items-center px-3 py-1 bg-gray-100 text-gray-700 text-xs font-semibold rounded-full">
                <?php echo esc_html($status); ?>
            </span>
        <?php endif; ?>
    </div>

    <h3 class="text-2xl font-heading font-bold text-primary mb-3">
        <?php echo esc_html(get_the_title()); ?>
    </h3>

    <div class="flex items-center gap-4 text-sm text-neutral mb-6">
        <?php if($municipio): ?>
        <div class="flex items-center gap-2">
            <span aria-hidden="true">📍</span> <?php echo esc_html($municipio); ?>
        </div>
        <?php endif; ?>
        <?php if($periodo): ?>
        <div class="flex items-center gap-2">
            <span aria-hidden="true">📅</span> <?php echo esc_html($periodo); ?>
        </div>
        <?php endif; ?>
    </div>

    <?php if($kpi1_val || $kpi2_val): ?>
    <div class="grid grid-cols-2 gap-4 mb-6 p-4 bg-white/60 rounded-xl">
        <?php if($kpi1_val): ?>
        <div>
            <div class="text-3xl font-heading font-bold text-accent-green"><?php echo esc_html($kpi1_val); ?></div>
            <div class="text-sm text-neutral"><?php echo esc_html($kpi1_lbl); ?></div>
        </div>
        <?php endif; ?>
        <?php if($kpi2_val): ?>
        <div>
            <div class="text-3xl font-heading font-bold text-accent-cyan"><?php echo esc_html($kpi2_val); ?></div>
            <div class="text-sm text-neutral"><?php echo esc_html($kpi2_lbl); ?></div>
        </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <p class="text-neutral mb-6 leading-relaxed">
        <?php echo esc_html(wp_trim_words(get_the_excerpt(), 25, '...')); ?>
    </p>

    <?php if(!empty($tecnologias_string)): ?>
    <div class="flex flex-wrap gap-2 mb-6">
        <?php foreach($tecnologias as $tech): ?>
            <span class="px-3 py-1 bg-gray-100 text-gray-700 text-xs rounded-full"><?php echo esc_html($tech); ?></span>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <a href="<?php echo esc_url(get_permalink()); ?>" class="inline-flex items-center text-sm font-semibold text-<?php echo esc_attr($color_prefix); ?>-600 hover:text-<?php echo esc_attr($color_prefix); ?>-800 transition-colors group">
        Ver projeto completo
        <svg class="ml-2 w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
    </a>
</div>