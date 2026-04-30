<?php
/**
 * Template Part: Hero Section Dinâmico
 * Variáveis aceitas via $args: 'badge', 'title', 'description', 'show_metrics'
 */
$badge = isset($args['badge']) ? $args['badge'] : '';
$title = isset($args['title']) ? $args['title'] : get_the_title();
$description = isset($args['description']) ? $args['description'] : '';
$show_metrics = isset($args['show_metrics']) ? $args['show_metrics'] : false;
?>

<section class="relative overflow-hidden grid-bg">
    <div class="absolute inset-0 bg-gradient-to-br from-blue-50 via-white to-cyan-50 gradient-animate"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28">
        <!-- Breadcrumb Simplificado -->
        <nav class="mb-8 fade-in-up" aria-label="Breadcrumb">
            <ol class="flex items-center space-x-2 text-sm">
                <li><a href="<?php echo esc_url(home_url('/')); ?>" class="text-neutral hover:text-primary transition-colors">Início</a></li>
                <li><span class="text-neutral/40">/</span></li>
                <li><span class="text-primary font-medium"><?php echo esc_html($title); ?></span></li>
            </ol>
        </nav>

        <div class="max-w-4xl">
            <?php if (!empty($badge)) : ?>
                <div class="inline-flex items-center px-4 py-2 bg-primary/10 text-primary text-sm font-semibold rounded-full mb-6 fade-in-up delay-100">
                    <?php echo esc_html($badge); ?>
                </div>
            <?php endif; ?>

            <h1 class="text-5xl lg:text-6xl font-heading font-bold text-primary leading-tight mb-6 fade-in-up delay-200">
                <?php echo esc_html($title); ?>
            </h1>

            <?php if (!empty($description)) : ?>
                <p class="text-xl lg:text-2xl text-neutral leading-relaxed mb-10 fade-in-up delay-300">
                    <?php echo esc_html($description); ?>
                </p>
            <?php endif; ?>

            <?php if ($show_metrics) : ?>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 fade-in-up delay-400">
                    <div>
                        <div class="text-4xl font-heading font-bold text-primary mb-1"><?php echo esc_html(get_theme_mod('metric_projetos', '30+')); ?></div>
                        <div class="text-sm text-neutral">Projetos entregues</div>
                    </div>
                    <div>
                        <div class="text-4xl font-heading font-bold text-accent-cyan mb-1"><?php echo esc_html(get_theme_mod('metric_municipios', '12')); ?></div>
                        <div class="text-sm text-neutral">Municípios atendidos</div>
                    </div>
                    <div>
                        <div class="text-4xl font-heading font-bold text-accent-green mb-1"><?php echo esc_html(get_theme_mod('metric_cidadaos', '847k')); ?></div>
                        <div class="text-sm text-neutral">Cidadãos impactados</div>
                    </div>
                    <div>
                        <div class="text-4xl font-heading font-bold text-accent-orange mb-1"><?php echo esc_html(get_theme_mod('metric_economia', 'R$ 4,2M')); ?></div>
                        <div class="text-sm text-neutral">Economia gerada</div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>