<?php
/**
 * Template Part: Bloco CTA Final
 */
$title = isset($args['title']) ? $args['title'] : 'Quer implementar um projeto similar?';
$desc = isset($args['desc']) ? $args['desc'] : 'Entre em contato para agendar um diagnóstico gratuito e conhecer como podemos transformar a gestão pública do seu município.';
$btn1_txt = isset($args['btn1_txt']) ? $args['btn1_txt'] : 'Agendar diagnóstico gratuito';
$btn1_url = isset($args['btn1_url']) ? $args['btn1_url'] : home_url('/contato#diagnostico');
$btn2_txt = isset($args['btn2_txt']) ? $args['btn2_txt'] : 'Ver todos os projetos';
$btn2_url = isset($args['btn2_url']) ? $args['btn2_url'] : get_post_type_archive_link('iniciativas');
?>

<section class="py-24 bg-gradient-to-br from-primary via-blue-800 to-primary text-white relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0 grid-bg"></div>
    </div>

    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl lg:text-5xl font-heading font-bold mb-6">
            <?php echo esc_html($title); ?>
        </h2>
        <p class="text-xl text-blue-100 mb-10 leading-relaxed max-w-2xl mx-auto">
            <?php echo esc_html($desc); ?>
        </p>

        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="<?php echo esc_url($btn1_url); ?>" class="inline-flex items-center justify-center px-8 py-4 bg-white text-primary font-heading font-bold text-lg rounded-lg hover:bg-blue-50 transition-all hover:shadow-2xl hover:scale-105">
                <?php echo esc_html($btn1_txt); ?>
                <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </a>
            <?php if($btn2_txt): ?>
            <a href="<?php echo esc_url($btn2_url); ?>" class="inline-flex items-center justify-center px-8 py-4 bg-transparent border-2 border-white text-white font-heading font-semibold text-lg rounded-lg hover:bg-white/10 transition-all">
                <?php echo esc_html($btn2_txt); ?>
                <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <?php endif; ?>
        </div>
    </div>
</section>