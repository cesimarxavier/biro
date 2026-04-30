<?php
/**
 * Customizer: Variáveis globais do Tema Birô
 */

function biro_customize_register($wp_customize) {
    
    // ---------------------------------------------------------
    // 1. DADOS DE CONTACTO E RODAPÉ
    // ---------------------------------------------------------
    $wp_customize->add_section('biro_contact_section', array(
        'title'    => 'Contactos e Rodapé',
        'priority' => 30,
    ));

    $wp_customize->add_setting('footer_description', array('default' => 'Birô de Inovação nos Municípios. Catalisador de inovação pública baseada em evidências.'));
    $wp_customize->add_control('footer_description', array('label' => 'Descrição Curta', 'section' => 'biro_contact_section', 'type' => 'textarea'));

    $wp_customize->add_setting('contact_address', array('default' => 'Instituto Metrópole Digital<br>UFRN - Natal/RN'));
    $wp_customize->add_control('contact_address', array('label' => 'Endereço', 'section' => 'biro_contact_section', 'type' => 'textarea'));

    $wp_customize->add_setting('contact_email', array('default' => 'contato@biro.imd.ufrn.br'));
    $wp_customize->add_control('contact_email', array('label' => 'E-mail', 'section' => 'biro_contact_section', 'type' => 'text'));

    $wp_customize->add_setting('contact_phone', array('default' => '(84) 9999-9999'));
    $wp_customize->add_control('contact_phone', array('label' => 'Telefone', 'section' => 'biro_contact_section', 'type' => 'text'));

    $redes = array('linkedin', 'twitter', 'instagram');
    foreach ($redes as $rede) {
        $wp_customize->add_setting("social_$rede", array('default' => '#'));
        $wp_customize->add_control("social_$rede", array('label' => "URL do " . ucfirst($rede), 'section' => 'biro_contact_section', 'type' => 'url'));
    }

    // ---------------------------------------------------------
    // 2. MÉTRICAS GLOBAIS (HERO HOME E INICIATIVAS)
    // ---------------------------------------------------------
    $wp_customize->add_section('biro_metrics_section', array(
        'title'    => 'Métricas Globais (Impacto)',
        'priority' => 31,
    ));

    $metrics = array(
        'metric_projetos'  => array('label' => 'Total de Projetos', 'default' => '30+'),
        'metric_municipios'=> array('label' => 'Municípios Atendidos', 'default' => '12'),
        'metric_cidadaos'  => array('label' => 'Cidadãos Impactados', 'default' => '847k'),
        'metric_economia'  => array('label' => 'Economia Gerada', 'default' => 'R$ 4,2M')
    );

    foreach ($metrics as $id => $data) {
        $wp_customize->add_setting($id, array('default' => $data['default']));
        $wp_customize->add_control($id, array('label' => $data['label'], 'section' => 'biro_metrics_section', 'type' => 'text'));
    }
}
add_action('customize_register', 'biro_customize_register');