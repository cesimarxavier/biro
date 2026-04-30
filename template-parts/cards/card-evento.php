<?php
/**
 * Template Part: Card do Custom Post Type "Eventos"
 * Requer contexto The Loop
 */

$post_id = get_the_ID();

// Metadados do Evento
$data_inicio_raw = get_post_meta($post_id, '_evt_data_inicio', true);
$hora_inicio     = get_post_meta($post_id, '_evt_hora_inicio', true);
$local           = get_post_meta($post_id, '_evt_local', true);
$vagas           = get_post_meta($post_id, '_evt_vagas', true);
$inscritos       = get_post_meta($post_id, '_evt_inscritos', true);
$link_inscricao  = get_post_meta($post_id, '_evt_link_inscricao', true);

// Processamento de Data
$data_inicio_formatada = '';
$dia = '';
$mes = '';
$ano = '';
$is_past = false;
$is_live = false; // Lógica simplificada: se a data for hoje
$status_class = 'proximo';

if ($data_inicio_raw) {
    $date_obj = new DateTime($data_inicio_raw);
    $now = new DateTime();
    
    $dia = $date_obj->format('d');
    $mes = date_i18n('M', $date_obj->getTimestamp()); // Mês abreviado e traduzido
    $ano = $date_obj->format('Y');
    
    // Determinar Status
    if ($date_obj->format('Y-m-d') === $now->format('Y-m-d')) {
        $is_live = true;
        $status_class = 'ao-vivo';
    } elseif ($date_obj < $now) {
        $is_past = true;
        $status_class = 'passado';
    }
}

// Taxonomias
$tipos = get_the_terms($post_id, 'tipo_evento');
$tipo_nome = ($tipos && !is_wp_error($tipos)) ? $tipos[0]->name : 'Evento';
$tipo_slug = ($tipos && !is_wp_error($tipos)) ? $tipos[0]->slug : 'all';

$participacoes = get_the_terms($post_id, 'participacao');
$participacao_nome = ($participacoes && !is_wp_error($participacoes)) ? $participacoes[0]->name : '';
$participacao_slug = ($participacoes && !is_wp_error($participacoes)) ? $participacoes[0]->slug : 'all';

// Mapeamento Dinâmico de Cores via Tailwind
$color_map = [
    'webinar'     => ['bg' => 'blue',   'text' => 'white', 'badge_bg' => 'purple', 'badge_text' => 'purple'],
    'workshop'    => ['bg' => 'cyan',   'text' => 'white', 'badge_bg' => 'cyan',   'badge_text' => 'cyan'],
    'conferencia' => ['bg' => 'green',  'text' => 'white', 'badge_bg' => 'green',  'badge_text' => 'green'],
    'palestra'    => ['bg' => 'orange', 'text' => 'white', 'badge_bg' => 'orange', 'badge_text' => 'orange']
];

$theme = isset($color_map[$tipo_slug]) ? $color_map[$tipo_slug] : ['bg' => 'gray', 'text' => 'white', 'badge_bg' => 'gray', 'badge_text' => 'gray'];

// Override para eventos passados
if ($is_past) {
    $theme['bg'] = 'gray';
    $opacity_class = 'opacity-75';
} else {
    $opacity_class = '';
}
?>

<article class="event-card bg-white rounded-2xl border <?php echo $is_live ? 'border-primary border-2 shadow-lg' : 'border-gray-200'; ?> overflow-hidden hover-lift <?php echo esc_attr($opacity_class); ?>" 
         data-type="<?php echo esc_attr($tipo_slug); ?>" 
         data-role="<?php echo esc_attr($participacao_slug); ?>" 
         data-status="<?php echo esc_attr($status_class); ?>" 
         data-date="<?php echo esc_attr($data_inicio_raw); ?>" 
         data-title="<?php echo esc_attr(get_the_title()); ?>">
    
    <div class="flex flex-col md:flex-row h-full">
        <!-- Date Badge -->
        <div class="event-date-badge bg-gradient-to-br from-<?php echo esc_attr($theme['bg']); ?>-500 to-<?php echo esc_attr($theme['bg']); ?>-600 text-white p-6 flex flex-col items-center justify-center min-w-[120px]">
            <div class="text-4xl font-heading font-bold"><?php echo esc_html($dia); ?></div>
            <div class="text-sm uppercase tracking-wide"><?php echo esc_html($mes); ?></div>
            <div class="text-xs mt-1"><?php echo esc_html($ano); ?></div>
            <?php if ($is_live) : ?>
                <div class="mt-3 px-3 py-1 bg-white/20 rounded-full text-xs font-semibold live-badge whitespace-nowrap">
                    🔴 AO VIVO
                </div>
            <?php endif; ?>
        </div>

        <!-- Content -->
        <div class="flex-1 p-6 flex flex-col">
            <div class="flex items-start justify-between mb-3">
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-2">
                        <span class="px-3 py-1 bg-<?php echo esc_attr($theme['badge_bg']); ?>-100 text-<?php echo esc_attr($theme['badge_text']); ?>-700 text-xs font-semibold rounded-full">
                            <?php echo esc_html($tipo_nome); ?>
                        </span>
                        <?php if ($participacao_nome) : ?>
                            <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded-full">
                                <?php echo esc_html($participacao_nome); ?>
                            </span>
                        <?php endif; ?>
                        <?php if ($is_past) : ?>
                            <span class="px-3 py-1 bg-gray-100 text-gray-700 text-xs font-semibold rounded-full">
                                ✓ Realizado
                            </span>
                        <?php endif; ?>
                    </div>
                    <h3 class="text-2xl font-heading font-bold text-primary mb-2">
                        <?php echo esc_html(get_the_title()); ?>
                    </h3>
                </div>
            </div>

            <p class="text-neutral mb-4 leading-relaxed flex-grow">
                <?php echo wp_trim_words(get_the_excerpt(), 25, '...'); ?>
            </p>

            <div class="flex flex-wrap items-center gap-4 text-sm text-neutral mb-6">
                <?php if ($hora_inicio) : ?>
                    <div class="flex items-center gap-2">
                        <span aria-hidden="true" class="text-accent-orange">⏰</span>
                        <span><?php echo esc_html($hora_inicio); ?></span>
                    </div>
                <?php endif; ?>
                <?php if ($local) : ?>
                    <div class="flex items-center gap-2">
                        <span aria-hidden="true" class="text-accent-orange">📍</span>
                        <span><?php echo esc_html($local); ?></span>
                    </div>
                <?php endif; ?>
                <?php if ($is_past && $inscritos) : ?>
                     <div class="flex items-center gap-2">
                        <span aria-hidden="true" class="text-neutral/60">👥</span>
                        <span><?php echo esc_html($inscritos); ?> participantes</span>
                    </div>
                <?php elseif (!$is_past && $vagas) : ?>
                    <div class="flex items-center gap-2">
                        <span aria-hidden="true" class="text-accent-orange">🎟️</span>
                        <span><?php echo esc_html($vagas); ?> vagas</span>
                    </div>
                <?php endif; ?>
            </div>

            <div class="flex gap-3 mt-auto">
                <?php if ($is_past) : ?>
                    <a href="<?php echo esc_url(get_permalink()); ?>" class="inline-flex items-center px-6 py-2 bg-gray-100 text-neutral font-semibold rounded-lg hover:bg-gray-200 transition-all text-sm">
                        Ver Detalhes/Materiais
                    </a>
                <?php else : ?>
                    <?php if ($link_inscricao) : ?>
                        <a href="<?php echo esc_url($link_inscricao); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center px-6 py-2 bg-primary text-white font-semibold rounded-lg hover:bg-primary/90 transition-all text-sm">
                            Participar Agora
                        </a>
                    <?php endif; ?>
                    <a href="<?php echo esc_url(get_permalink()); ?>" class="inline-flex items-center px-6 py-2 border-2 border-gray-300 text-neutral font-semibold rounded-lg hover:bg-gray-50 transition-all text-sm">
                        Ver Detalhes
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</article>