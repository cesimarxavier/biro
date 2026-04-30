<?php
/**
 * Template Name: Parcerias
 */
get_header(); ?>

<main id="main-content">
    
    <!-- Hero Modular -->
    <?php
    get_template_part('template-parts/section-hero', null, array(
        'badge'        => 'Ecossistema Colaborativo',
        'title'        => 'Construímos ecossistemas de inovação através de parcerias estratégicas',
        'description'  => 'Conectamos academia, iniciativa privada, governo e terceiro setor para transformar desafios municipais em oportunidades de impacto social mensurável.',
        'show_metrics' => false
    ));
    ?>

    <!-- Secção: Parceiros Estratégicos (Loop Dinâmico de CPT) -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mb-16">
                <h2 class="text-4xl lg:text-5xl font-heading font-bold text-primary mb-6">Nossos parceiros estratégicos</h2>
                <p class="text-xl text-neutral leading-relaxed">Organizações que compartilham nossa visão de transformação da gestão pública através de tecnologia e evidências.</p>
            </div>

            <?php
            // Obtenção da taxonomia 'tipo_parceiro' ordenada
            $termos_parceiro = get_terms(array(
                'taxonomy'   => 'tipo_parceiro',
                'hide_empty' => true,
            ));

            if (!is_wp_error($termos_parceiro) && !empty($termos_parceiro)) :
                foreach ($termos_parceiro as $termo) :
                    
                    // Query para os parceiros desta taxonomia específica
                    $args_parceiros = array(
                        'post_type'      => 'parceiros',
                        'posts_per_page' => -1,
                        'tax_query'      => array(
                            array(
                                'taxonomy' => 'tipo_parceiro',
                                'field'    => 'term_id',
                                'terms'    => $termo->term_id,
                            ),
                        ),
                    );
                    $query_parceiros = new WP_Query($args_parceiros);

                    if ($query_parceiros->have_posts()) :
            ?>
                        <div class="mb-16">
                            <h3 class="text-2xl font-heading font-bold text-primary mb-8"><?php echo esc_html($termo->name); ?></h3>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                                <?php
                                while ($query_parceiros->have_posts()) : $query_parceiros->the_post();
                                    $url_parceiro = get_post_meta(get_the_ID(), '_parc_url', true);
                                ?>
                                    <div class="partner-logo flex items-center justify-center p-6 bg-gray-50 rounded-xl hover-lift">
                                        <?php if ($url_parceiro) : ?>
                                            <a href="<?php echo esc_url($url_parceiro); ?>" target="_blank" rel="noopener noreferrer" class="block w-full text-center">
                                        <?php else : ?>
                                            <div class="block w-full text-center">
                                        <?php endif; ?>
                                        
                                        <?php if (has_post_thumbnail()) : ?>
                                            <!-- Bypassing srcset for max quality on logos -->
                                            <?php $logo_url = get_the_post_thumbnail_url(get_the_ID(), 'full'); ?>
                                            <img src="<?php echo esc_url($logo_url); ?>" alt="<?php the_title_attribute(); ?>" class="max-h-16 w-auto mx-auto object-contain" style="image-rendering: -webkit-optimize-contrast;">
                                        <?php else : ?>
                                            <div class="font-heading font-bold text-2xl text-primary mb-2"><?php the_title(); ?></div>
                                        <?php endif; ?>

                                        <?php if ($url_parceiro) : ?>
                                            </a>
                                        <?php else : ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php
                                endwhile;
                                wp_reset_postdata();
                                ?>
                            </div>
                        </div>
            <?php
                    endif;
                endforeach;
            endif;
            ?>
        </div>
    </section>

    <!-- Benefícios de Ser Parceiro -->
    <section class="py-24 bg-gradient-to-br from-gray-50 to-white">
        <!-- Renderização estática baseada no HTML original de parcerias -->
    </section>

    <!-- CTA Final -->
    <?php
    get_template_part('template-parts/section-cta', null, array(
        'title'    => 'Vamos construir juntos o futuro da gestão pública?',
        'desc'     => 'Entre em contato para explorarmos oportunidades de colaboração estratégica entre sua instituição e o Birô.',
        'btn1_txt' => 'Manifestar interesse',
        'btn1_url' => home_url('/contato#parceria'),
        'btn2_txt' => 'Agendar reunião',
        'btn2_url' => home_url('/contato')
    ));
    ?>

</main>

<?php get_footer(); ?>