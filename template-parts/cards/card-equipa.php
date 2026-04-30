<?php
/**
 * Template Part: Card do Custom Post Type "Equipa"
 * Requer contexto The Loop
 */

$post_id = get_the_ID();
$nome = get_the_title();

// Extração das iniciais para o fallback visual (Ex: "João Silva" -> "JS")
$iniciais = '';
$palavras_nome = explode(' ', $nome);
if (count($palavras_nome) >= 2) {
    $iniciais = mb_substr($palavras_nome[0], 0, 1) . mb_substr(end($palavras_nome), 0, 1);
} else {
    $iniciais = mb_substr($nome, 0, 2);
}

// Metadados
$cargo = get_post_meta($post_id, '_eqp_cargo', true);
$instituicao = get_post_meta($post_id, '_eqp_instituicao', true);
$projetos_count = get_post_meta($post_id, '_eqp_projetos_count', true);
$projetos_count = $projetos_count ? $projetos_count : '0';

// Expertise (Tags separadas por vírgula)
$expertise_string = get_post_meta($post_id, '_eqp_expertise', true); // Assumindo que pode ser adicionado ou convertido. Aqui usamos o conceito de taxonomia 'nivel_academico' ou campo solto
$expertise_tags = $expertise_string ? array_map('trim', explode(',', $expertise_string)) : [];

// Taxonomia de Área (Para cores e filtros)
$areas = get_the_terms($post_id, 'area_atuacao');
$area_slugs = [];
$area_primaria = 'default';

if ($areas && !is_wp_error($areas)) {
    foreach ($areas as $area) {
        $area_slugs[] = $area->slug;
    }
    $area_primaria = $area_slugs[0];
}
$areas_data = implode(' ', $area_slugs);
$expertise_data = implode(' ', array_map('sanitize_title', $expertise_tags));

// Paleta de gradientes baseada na área primária
$paletas = [
    'cidades-inteligentes' => ['from' => 'from-primary', 'to' => 'to-blue-600', 'text' => 'text-primary'],
    'gestao-territorial'   => ['from' => 'from-accent-cyan', 'to' => 'to-cyan-600', 'text' => 'text-accent-cyan'],
    'dados-publicos'       => ['from' => 'from-accent-green', 'to' => 'to-green-600', 'text' => 'text-accent-green'],
    'plataformas-digitais' => ['from' => 'from-accent-orange', 'to' => 'to-orange-600', 'text' => 'text-accent-orange'],
    'default'              => ['from' => 'from-accent-purple', 'to' => 'to-purple-600', 'text' => 'text-accent-purple']
];

$theme = array_key_exists($area_primaria, $paletas) ? $paletas[$area_primaria] : $paletas['default'];
?>

<article class="researcher-card bg-white rounded-2xl border border-gray-200 overflow-hidden hover-lift" 
         data-expertise="<?php echo esc_attr($expertise_data); ?>" 
         data-area="<?php echo esc_attr($areas_data); ?>" 
         data-name="<?php echo esc_attr(strtolower($nome)); ?>">
    
    <!-- Header / Imagem -->
    <div class="relative h-64 bg-gradient-to-br <?php echo esc_attr($theme['from'] . ' ' . $theme['to']); ?>">
        <?php if (has_post_thumbnail()) : ?>
            <?php the_post_thumbnail('large', ['class' => 'profile-photo w-full h-full object-cover mix-blend-overlay opacity-80', 'alt' => esc_attr($nome)]); ?>
        <?php else : ?>
            <div class="absolute inset-0 flex items-center justify-center">
                <span class="text-8xl font-heading font-bold text-white opacity-30 uppercase">
                    <?php echo esc_html($iniciais); ?>
                </span>
            </div>
        <?php endif; ?>
    </div>

    <!-- Body -->
    <div class="p-6 flex flex-col h-[calc(100%-16rem)]">
        <div class="mb-4 flex-grow">
            <h3 class="text-xl font-heading font-bold <?php echo esc_attr($theme['text']); ?> mb-1">
                <?php echo esc_html($nome); ?>
            </h3>
            <?php if ($cargo) : ?>
                <p class="text-sm text-neutral mb-2"><?php echo esc_html($cargo); ?></p>
            <?php endif; ?>
            <?php if ($instituicao) : ?>
                <p class="text-xs text-neutral/70"><?php echo esc_html($instituicao); ?></p>
            <?php endif; ?>
        </div>

        <?php if (!empty($expertise_tags)) : ?>
        <div class="mb-4">
            <h4 class="text-xs font-semibold text-neutral uppercase tracking-wide mb-2">Expertise</h4>
            <div class="flex flex-wrap gap-2">
                <?php foreach ($expertise_tags as $tag) : ?>
                    <span class="expertise-badge px-3 py-1 bg-gray-100 text-gray-700 text-xs font-medium rounded-full">
                        <?php echo esc_html(trim($tag)); ?>
                    </span>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <div class="pt-4 border-t border-gray-100 mt-auto">
            <a href="<?php echo esc_url(get_post_type_archive_link('iniciativas')); ?>?pesquisador=<?php echo get_the_ID(); ?>" class="flex items-center justify-between text-sm font-semibold <?php echo esc_attr($theme['text']); ?> hover:opacity-80 transition-opacity group">
                <span><?php echo esc_html($projetos_count); ?> projetos associados</span>
                <span aria-hidden="true" class="group-hover:translate-x-1 transition-transform">→</span>
            </a>
        </div>
    </div>
</article>