<?php
/**
 * Configurações Globais do Tema Birô
 */

if (!function_exists('biro_theme_setup')) {
    function biro_theme_setup() {
        add_theme_support('title-tag');
        add_theme_support('post-thumbnails');
        add_theme_support('custom-logo', array(
            'height'      => 80,
            'width'       => 250,
            'flex-width'  => true,
            'flex-height' => true,
        ));

        register_nav_menus(array(
            'header-menu'   => 'Menu Principal (Cabeçalho)',
            'footer-menu-1' => 'Menu Rodapé (Navegação)',
            'footer-menu-2' => 'Menu Rodapé (Recursos)',
            'footer-bottom' => 'Menu Rodapé (Links Inferiores)'
        ));
    }
}
add_action('after_setup_theme', 'biro_theme_setup');

if (!function_exists('biro_enqueue_scripts')) {
    function biro_enqueue_scripts() {
        wp_enqueue_script('tailwind', 'https://cdn.tailwindcss.com', array(), null, false);
        wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap', array(), null);
        wp_enqueue_style('biro-style', get_stylesheet_uri(), array(), wp_get_theme()->get('Version'));
        
        // Tailwind config via script tag injetado no head
        wp_add_inline_script('tailwind', '
            tailwind.config = {
                theme: {
                    extend: {
                        fontFamily: { sans: ["Inter", "sans-serif"], heading: ["Manrope", "sans-serif"] },
                        colors: { primary: "#1E3A8A", neutral: "#4B5563", "accent-cyan": "#06B6D4", "accent-green": "#10B981", "accent-orange": "#F97316", "accent-purple": "#8B5CF6", "accent-pink": "#EC4899" }
                    }
                }
            };
        ', 'before');
    }
}
add_action('wp_enqueue_scripts', 'biro_enqueue_scripts');

/**
 * Filtro para injetar classes CSS nativas nos itens de menu.
 */
function biro_add_menu_li_class($classes, $item, $args) {
    if (isset($args->add_li_class)) {
        $classes[] = $args->add_li_class;
    }
    return $classes;
}
add_filter('nav_menu_css_class', 'biro_add_menu_li_class', 1, 3);