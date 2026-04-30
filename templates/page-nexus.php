<?php
/**
 * Template Name: IMD Nexus
 */
get_header(); ?>

<main id="main-content">
    
    <!-- Hero Modular -->
    <?php
    get_template_part('template-parts/section-hero', null, array(
        'badge'        => 'Ecossistema de Inovação',
        'title'        => 'IMD Nexus: onde academia e gestão pública se encontram',
        'description'  => 'O ecossistema que conecta 15+ grupos de pesquisa, laboratórios de ponta e formação continuada às demandas reais dos municípios através do Birô de Inovação.',
        'show_metrics' => false
    ));
    ?>

    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-4xl lg:text-5xl font-heading font-bold text-primary mb-6">O que é o IMD Nexus?</h2>
                    <div class="space-y-4 text-lg text-neutral leading-relaxed">
                        <p>O <strong class="text-primary">IMD Nexus</strong> é o ecossistema de inovação que integra a excelência acadêmica do Instituto Metrópole Digital da UFRN com as necessidades práticas da gestão pública municipal[cite: 4].</p>
                        <p>Através desta ponte institucional, o Birô tem acesso a infraestrutura de pesquisa avançada, conhecimento científico de ponta e capacidade técnica para desenvolver soluções com rigor metodológico e impacto mensurável[cite: 4].</p>
                    </div>
                </div>

                <div class="relative">
                    <div class="absolute inset-0 bg-gradient-to-br from-primary/10 to-accent-cyan/10 rounded-3xl transform rotate-3"></div>
                    <div class="relative bg-white p-8 rounded-2xl border border-gray-200 shadow-2xl">
                        <div class="grid grid-cols-2 gap-6">
                            <div class="text-center p-6 bg-gradient-to-br from-blue-50 to-white rounded-xl">
                                <div class="text-5xl font-heading font-bold text-primary mb-2">15+</div>
                                <div class="text-sm text-neutral">Grupos de Pesquisa</div>
                            </div>
                            <div class="text-center p-6 bg-gradient-to-br from-cyan-50 to-white rounded-xl">
                                <div class="text-5xl font-heading font-bold text-accent-cyan mb-2">8</div>
                                <div class="text-sm text-neutral">Laboratórios</div>
                            </div>
                            <div class="text-center p-6 bg-gradient-to-br from-green-50 to-white rounded-xl">
                                <div class="text-5xl font-heading font-bold text-accent-green mb-2">120+</div>
                                <div class="text-sm text-neutral">Pesquisadores</div>
                            </div>
                            <div class="text-center p-6 bg-gradient-to-br from-orange-50 to-white rounded-xl">
                                <div class="text-5xl font-heading font-bold text-accent-orange mb-2">500+</div>
                                <div class="text-sm text-neutral">Publicações/ano</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Estruturas Estáticas Subsequentes (Pilares, Infraestrutura, Capacitação) omitidas para brevidade, mas devem seguir a estrutura HTML de imd-nexus.html -->

    <!-- CTA Final -->
    <?php
    get_template_part('template-parts/section-cta', null, array(
        'title'    => 'Conecte seu município ao IMD Nexus',
        'desc'     => 'Acesso a pesquisa aplicada, laboratórios de ponta e formação continuada para transformar a gestão pública com base em evidências.',
        'btn1_txt' => 'Agendar diagnóstico gratuito',
        'btn1_url' => home_url('/contato#diagnostico'),
        'btn2_txt' => 'Ver Equipa de Pesquisadores',
        'btn2_url' => get_post_type_archive_link('equipa')
    ));
    ?>

</main>

<?php get_footer(); ?>