<?php
/**
 * Renderiza Publicações e Relatórios
 */
$post_id = get_the_ID();
$autores = get_post_meta($post_id, '_pub_autores', true);
$ano     = get_post_meta($post_id, '_pub_ano', true);
$link    = get_post_meta($post_id, '_pub_link', true);
$tipos   = get_the_terms($post_id, 'tipo_publicacao');
$slug    = ($tipos && !is_wp_error($tipos)) ? $tipos[0]->slug : 'all';
$nome    = ($tipos && !is_wp_error($tipos)) ? $tipos[0]->name : 'Documento';

$cores = ['relatorio-tecnico' => 'accent-green', 'artigo-cientifico' => 'primary', 'conferencia' => 'accent-cyan'];
$cor = isset($cores[$slug]) ? $cores[$slug] : 'primary';
?>
<article class="publication-card bg-white p-6 rounded-2xl border border-gray-200 hover-lift" data-category="<?php echo esc_attr($slug); ?>" data-type="<?php echo esc_attr($slug); ?>">
    <div class="flex items-center justify-between mb-4">
        <span class="inline-flex items-center px-3 py-1 bg-<?php echo esc_attr($cor); ?>/10 text-<?php echo esc_attr($cor); ?> text-xs font-semibold rounded-full"><?php echo esc_html($nome); ?></span>
        <span class="text-xs text-neutral"><?php echo esc_html($ano); ?></span>
    </div>
    <h3 class="text-xl font-heading font-bold text-<?php echo esc_attr($cor); ?> mb-3 leading-tight"><?php the_title(); ?></h3>
    <p class="text-sm text-neutral leading-relaxed mb-4"><?php echo wp_trim_words(get_the_excerpt(), 20); ?></p>
    <div class="flex items-center gap-4 mb-4 text-xs text-neutral">
        <div class="flex items-center gap-1"><span><?php echo esc_html($autores); ?></span></div>
    </div>
    <?php if($link): ?>
    <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
        <a href="<?php echo esc_url($link); ?>" target="_blank" class="inline-flex items-center text-sm font-semibold text-<?php echo esc_attr($cor); ?> hover:opacity-80 transition-colors">Aceder Documento →</a>
    </div>
    <?php endif; ?>
</article>