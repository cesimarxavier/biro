<?php
/**
 * Renderiza Dados Abertos (Datasets)
 */
$post_id = get_the_ID();
$ano     = get_post_meta($post_id, '_pub_ano', true);
$link    = get_post_meta($post_id, '_pub_link', true);
?>
<article class="dataset-card bg-white p-8 rounded-2xl border border-gray-200 hover-lift" data-category="dataset-aberto">
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-3">
            <div class="w-14 h-14 bg-gradient-to-br from-primary to-purple-600 rounded-xl flex items-center justify-center text-white">🗄️</div>
            <div>
                <h3 class="text-xl font-heading font-bold text-primary"><?php the_title(); ?></h3>
                <p class="text-sm text-neutral">Atualizado em <?php echo esc_html($ano); ?></p>
            </div>
        </div>
        <span class="inline-flex items-center px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">Aberto</span>
    </div>
    <p class="text-neutral leading-relaxed mb-6"><?php echo get_the_excerpt(); ?></p>
    <div class="pt-6 border-t border-gray-100 flex items-center gap-3">
        <?php if($link): ?>
        <a href="<?php echo esc_url($link); ?>" target="_blank" class="flex-1 inline-flex items-center justify-center px-6 py-3 bg-primary text-white font-semibold rounded-lg hover:bg-primary/90 transition-all">Baixar Dataset</a>
        <?php endif; ?>
    </div>
</article>