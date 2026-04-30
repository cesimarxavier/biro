<?php
/**
 * Template de Erro 404
 */
get_header(); ?>

<main id="main-content">
    <section class="py-24 lg:py-32 bg-gradient-to-br from-blue-50 via-white to-cyan-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <div class="float-animation mb-8">
                    <svg class="w-32 h-32 mx-auto text-primary/20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>

                <h1 class="number-404 font-heading mb-6 fade-in-up text-[8rem] lg:text-[12rem] font-extrabold leading-none bg-clip-text text-transparent bg-gradient-to-br from-primary via-accent-cyan to-accent-green">404</h1>

                <h2 class="text-4xl lg:text-5xl font-heading font-bold text-primary mb-6 fade-in-up delay-100">
                    Página não encontrada
                </h2>

                <p class="text-xl text-neutral max-w-2xl mx-auto leading-relaxed fade-in-up delay-200">
                    Desculpe, não conseguimos encontrar a página que você está procurando. Ela pode ter sido removida, renomeada ou talvez nunca tenha existido[cite: 2].
                </p>
            </div>

            <!-- Ações Rápidas -->
            <div class="max-w-4xl mx-auto fade-in-up delay-300">
                <div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-xl">
                    <h3 class="text-xl font-heading font-bold text-primary mb-6 text-center">O que você gostaria de fazer?</h3>
                    <div class="grid md:grid-cols-2 gap-4">
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="flex items-center gap-4 p-6 bg-gradient-to-br from-blue-50 to-white rounded-xl border border-blue-100 hover-lift group">
                            <div class="flex-1">
                                <h4 class="font-heading font-bold text-primary mb-1 group-hover:text-primary/80 transition-colors">Voltar ao Início</h4>
                                <p class="text-sm text-neutral">Página inicial do Birô</p>
                            </div>
                        </a>
                        <a href="<?php echo esc_url(get_post_type_archive_link('iniciativas')); ?>" class="flex items-center gap-4 p-6 bg-gradient-to-br from-green-50 to-white rounded-xl border border-green-100 hover-lift group">
                            <div class="flex-1">
                                <h4 class="font-heading font-bold text-accent-green mb-1 group-hover:text-accent-green/80 transition-colors">Projetos Realizados</h4>
                                <p class="text-sm text-neutral">Cases de sucesso</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>