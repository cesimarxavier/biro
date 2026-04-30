<?php
/**
 * Single: Detalhes do Custom Post Type "Eventos"
 */
get_header();

while (have_posts()) : the_post();
    $post_id = get_the_ID();

    $data_inicio   = get_post_meta($post_id, '_evt_data_inicio', true);
    $hora_inicio   = get_post_meta($post_id, '_evt_hora_inicio', true);
    $local         = get_post_meta($post_id, '_evt_local', true);
    $vagas         = get_post_meta($post_id, '_evt_vagas', true);
    $url_inscricao = get_post_meta($post_id, '_evt_link_inscricao', true);
    
    // Configuração para o JS interceptar e processar o Countdown
    $datetime_iso  = $data_inicio ? $data_inicio . 'T00:00:00' : ''; 

    // Formatação visual da data
    $data_formatada = '';
    if ($data_inicio) {
        $date_obj = new DateTime($data_inicio);
        $data_formatada = date_i18n('d \d\e F, Y', $date_obj->getTimestamp());
    }

    $tipos = get_the_terms($post_id, 'tipo_evento');
    $tipo_nome = ($tipos && !is_wp_error($tipos)) ? $tipos[0]->name : 'Evento';
?>

<main id="main-content">
    <!-- Hero Evento -->
    <section class="relative overflow-hidden bg-gradient-to-br from-accent-cyan via-cyan-600 to-blue-700 text-white">
        <div class="absolute inset-0 opacity-20"><div class="absolute inset-0 grid-bg"></div></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20">
            <nav class="mb-8 fade-in-up" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-2 text-sm text-white/80">
                    <li><a href="<?php echo esc_url(home_url('/')); ?>" class="hover:text-white transition-colors">Início</a></li>
                    <li><span class="text-white/40">/</span></li>
                    <li><a href="<?php echo esc_url(get_post_type_archive_link('eventos')); ?>" class="hover:text-white transition-colors">Agenda</a></li>
                    <li><span class="text-white/40">/</span></li>
                    <li><span class="text-white font-medium"><?php the_title(); ?></span></li>
                </ol>
            </nav>

            <div class="grid lg:grid-cols-5 gap-12 items-start">
                <div class="lg:col-span-3">
                    <div class="flex flex-wrap items-center gap-3 mb-6 fade-in-up delay-100">
                        <span class="inline-flex items-center px-4 py-2 bg-white/20 backdrop-blur-sm text-white text-sm font-semibold rounded-full border border-white/30">
                            <?php echo esc_html($tipo_nome); ?>
                        </span>
                        <?php if ((int)$vagas > 0) : ?>
                        <span class="inline-flex items-center px-4 py-2 bg-accent-green/90 text-white text-sm font-semibold rounded-full vacancy-pulse">
                            ✓ Vagas Disponíveis
                        </span>
                        <?php endif; ?>
                    </div>

                    <h1 class="text-5xl lg:text-6xl font-heading font-bold leading-tight mb-6 fade-in-up delay-200">
                        <?php the_title(); ?>
                    </h1>

                    <div class="text-xl text-white/90 leading-relaxed mb-8 fade-in-up delay-300">
                        <?php the_excerpt(); ?>
                    </div>

                    <div class="flex flex-wrap items-center gap-6 text-white/90 fade-in-up delay-400">
                        <?php if ($data_formatada) : ?>
                        <div class="flex items-center gap-2">
                            <span aria-hidden="true">📅</span> <span class="font-semibold"><?php echo esc_html($data_formatada); ?></span>
                        </div>
                        <?php endif; ?>
                        <?php if ($hora_inicio) : ?>
                        <div class="flex items-center gap-2">
                            <span aria-hidden="true">⏰</span> <span class="font-semibold"><?php echo esc_html($hora_inicio); ?></span>
                        </div>
                        <?php endif; ?>
                        <?php if ($local) : ?>
                        <div class="flex items-center gap-2">
                            <span aria-hidden="true">📍</span> <span class="font-semibold"><?php echo esc_html($local); ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Modulo Cronómetro -->
                <div class="lg:col-span-2">
                    <?php if ($datetime_iso) : ?>
                    <div class="countdown-box p-8 rounded-2xl text-center fade-in-up delay-400" data-countdown-target="<?php echo esc_attr($datetime_iso); ?>">
                        <div class="text-sm uppercase tracking-wide mb-4 text-white/80">Evento em</div>
                        <div class="grid grid-cols-4 gap-4 mb-6">
                            <div><div class="text-4xl font-heading font-bold countdown-days">--</div><div class="text-xs uppercase tracking-wide text-white/70 mt-1">Dias</div></div>
                            <div><div class="text-4xl font-heading font-bold countdown-hours">--</div><div class="text-xs uppercase tracking-wide text-white/70 mt-1">Horas</div></div>
                            <div><div class="text-4xl font-heading font-bold countdown-minutes">--</div><div class="text-xs uppercase tracking-wide text-white/70 mt-1">Min</div></div>
                            <div><div class="text-4xl font-heading font-bold countdown-seconds">--</div><div class="text-xs uppercase tracking-wide text-white/70 mt-1">Seg</div></div>
                        </div>
                        <?php if ($vagas) : ?>
                        <div class="text-sm text-white/70">
                            <strong class="text-white"><?php echo esc_html($vagas); ?> vagas</strong> restantes
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content & Sidebar -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-3 gap-12">
                
                <div class="lg:col-span-2 space-y-12">
                    <div class="bg-white p-8 rounded-2xl border border-gray-200">
                        <h2 class="text-3xl font-heading font-bold text-primary mb-6">Sobre o Evento</h2>
                        <div class="prose prose-lg max-w-none text-neutral">
                            <?php the_content(); ?>
                        </div>
                    </div>
                </div>

                <!-- Sidebar / Inscrição -->
                <div class="lg:col-span-1">
                    <div class="sticky-sidebar space-y-6">
                        <?php if ($url_inscricao) : ?>
                        <div class="bg-white p-8 rounded-2xl border-2 border-primary shadow-xl text-center">
                            <h3 class="text-2xl font-heading font-bold text-primary mb-4">Garantir Vaga</h3>
                            <a href="<?php echo esc_url($url_inscricao); ?>" target="_blank" rel="noopener noreferrer" class="block w-full px-6 py-4 bg-primary text-white font-heading font-bold text-lg rounded-lg hover:bg-primary/90 transition-all hover:shadow-lg">
                                Fazer Inscrição Externa
                            </a>
                        </div>
                        <?php endif; ?>

                        <div class="bg-gradient-to-br from-blue-50 to-white p-6 rounded-2xl border border-blue-100">
                            <h4 class="font-heading font-bold text-primary mb-4">Compartilhar Evento</h4>
                            <div class="flex gap-3">
                                <a href="https://wa.me/?text=<?php echo urlencode(get_the_title() . ' ' . get_permalink()); ?>" target="_blank" class="flex-1 px-4 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-all flex items-center justify-center gap-2 text-sm font-semibold">
                                    WhatsApp
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
<?php endwhile; get_footer(); ?>