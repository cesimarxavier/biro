<!DOCTYPE html>
<html <?php language_attributes(); ?> class="scroll-smooth">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php bloginfo('description'); ?>">
    <?php wp_head(); ?>
</head>
<body <?php body_class('bg-white text-neutral-800'); ?>>
    <?php wp_body_open(); ?>

    <!-- Acessibilidade: Salto de Navegação -->
    <a href="#main-content" class="skip-link sr-only focus:not-sr-only focus:absolute focus:top-0 focus:left-0 focus:z-[100] focus:p-4 focus:bg-primary focus:text-white">
        Pular para o conteúdo principal
    </a>

    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-sm border-b border-gray-200">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" aria-label="Navegação principal">
            <div class="flex justify-between items-center h-20">
                
                <div class="flex-shrink-0">
                    <a href="<?php echo esc_url(home_url('/')); ?>" rel="home" class="logo-biro text-primary hover:text-primary/80 transition-colors flex items-center gap-2">
                        <?php 
                        if (has_custom_logo()) {
                            the_custom_logo();
                        } else {
                            echo esc_html(get_bloginfo('name'));
                        } 
                        ?>
                    </a>
                </div>

                <div class="hidden lg:flex items-center space-x-1">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'header-menu',
                        'container'      => false,
                        'items_wrap'     => '%3$s',
                        'fallback_cb'    => '__return_false',
                        'add_li_class'   => 'px-4 py-2 text-sm font-medium text-neutral hover:text-primary transition-colors'
                    ));
                    ?>
                </div>

                <button type="button" class="lg:hidden p-2 text-neutral hover:text-primary" aria-label="Abrir menu" aria-expanded="false" aria-controls="mobile-menu" id="mobile-menu-button">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>

            <div class="lg:hidden hidden" id="mobile-menu" role="region" aria-label="Menu móvel">
                <div class="px-2 pt-2 pb-3 space-y-1">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'header-menu',
                        'container'      => false,
                        'items_wrap'     => '%3$s',
                        'fallback_cb'    => '__return_false',
                        'add_li_class'   => 'block px-3 py-2 text-base font-medium text-neutral hover:text-primary'
                    ));
                    ?>
                </div>
            </div>
        </nav>
    </header>