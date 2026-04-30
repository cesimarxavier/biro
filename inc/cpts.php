<?php
/**
 * Registo de Custom Post Types e Taxonomias
 */

function biro_register_cpts_and_taxonomies() {

    // ---------------------------------------------------------
    // 1. INICIATIVAS (Projetos)
    // ---------------------------------------------------------
    register_post_type('iniciativas', array(
        'labels'      => array('name' => 'Projetos', 'singular_name' => 'Projeto'),
        'public'      => true,
        'has_archive' => true,
        'menu_icon'   => 'dashicons-portfolio',
        'supports'    => array('title', 'editor', 'thumbnail', 'excerpt'),
        'rewrite'     => array('slug' => 'iniciativas'),
    ));

    register_taxonomy('categoria_projeto', 'iniciativas', array(
        'labels'       => array('name' => 'Categorias de Projeto'),
        'hierarchical' => true,
        'show_in_rest' => true,
    ));

    register_taxonomy('status_projeto', 'iniciativas', array(
        'labels'       => array('name' => 'Status do Projeto'),
        'hierarchical' => true,
        'show_in_rest' => true,
    ));

    // ---------------------------------------------------------
    // 2. EQUIPA (Pesquisadores)
    // ---------------------------------------------------------
    register_post_type('equipa', array(
        'labels'      => array('name' => 'Equipa', 'singular_name' => 'Pesquisador'),
        'public'      => true,
        'has_archive' => true,
        'menu_icon'   => 'dashicons-groups',
        'supports'    => array('title', 'thumbnail'),
        'rewrite'     => array('slug' => 'equipe'),
    ));

    register_taxonomy('area_atuacao', 'equipa', array(
        'labels'       => array('name' => 'Áreas de Atuação'),
        'hierarchical' => true,
    ));

    register_taxonomy('nivel_academico', 'equipa', array(
        'labels'       => array('name' => 'Nível Académico'),
        'hierarchical' => true,
    ));

    // ---------------------------------------------------------
    // 3. EVENTOS (Agenda)
    // ---------------------------------------------------------
    register_post_type('eventos', array(
        'labels'      => array('name' => 'Eventos', 'singular_name' => 'Evento'),
        'public'      => true,
        'has_archive' => true,
        'menu_icon'   => 'dashicons-calendar-alt',
        'supports'    => array('title', 'editor', 'thumbnail', 'excerpt'),
        'rewrite'     => array('slug' => 'eventos'),
    ));

    register_taxonomy('tipo_evento', 'eventos', array(
        'labels'       => array('name' => 'Tipos de Evento'),
        'hierarchical' => true,
    ));

    register_taxonomy('participacao', 'eventos', array(
        'labels'       => array('name' => 'Tipo de Participação'),
        'hierarchical' => true,
    ));

    // ---------------------------------------------------------
    // 4. PARCEIROS
    // ---------------------------------------------------------
    register_post_type('parceiros', array(
        'labels'      => array('name' => 'Parceiros', 'singular_name' => 'Parceiro'),
        'public'      => false,
        'show_ui'     => true,
        'has_archive' => false,
        'menu_icon'   => 'dashicons-building',
        'supports'    => array('title', 'thumbnail'),
    ));

    register_taxonomy('tipo_parceiro', 'parceiros', array(
        'labels'       => array('name' => 'Tipos de Parceiro'),
        'hierarchical' => true,
    ));

    // 5. PUBLICAÇÕES & DADOS
    register_post_type('publicacoes', array(
        'labels'      => array('name' => 'Publicações', 'singular_name' => 'Publicação'),
        'public'      => true,
        'has_archive' => true,
        'menu_icon'   => 'dashicons-book',
        'supports'    => array('title', 'excerpt'), // O ficheiro original não exibe single-page para publicações
        'rewrite'     => array('slug' => 'publicacoes'),
    ));

    register_taxonomy('tipo_publicacao', 'publicacoes', array(
        'labels'       => array('name' => 'Tipos de Publicação'),
        'hierarchical' => true,
    ));
}
add_action('init', 'biro_register_cpts_and_taxonomies');