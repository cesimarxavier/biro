<?php
/**
 * Configuração de Meta Boxes nativas (Sem dependência de plugins)
 */

function biro_add_custom_metaboxes() {
    // Iniciativas
    add_meta_box('biro_iniciativas_meta', 'Detalhes do Projeto', 'biro_iniciativas_meta_callback', 'iniciativas', 'normal', 'high');
    
    // Equipa
    add_meta_box('biro_equipa_meta', 'Dados do Pesquisador', 'biro_equipa_meta_callback', 'equipa', 'normal', 'high');
    
    // Eventos
    add_meta_box('biro_eventos_meta', 'Informações do Evento', 'biro_eventos_meta_callback', 'eventos', 'normal', 'high');
    
    // Parceiros
    add_meta_box('biro_parceiros_meta', 'Dados Institucionais', 'biro_parceiros_meta_callback', 'parceiros', 'normal', 'high');

    add_meta_box('biro_pub_meta', 'Detalhes da Publicação', 'biro_pub_meta_callback', 'publicacoes', 'normal', 'high');
}
add_action('add_meta_boxes', 'biro_add_custom_metaboxes');

// --- Callbacks de Renderização ---

function biro_iniciativas_meta_callback($post) {
    wp_nonce_field('biro_save_meta', 'biro_meta_nonce');
    $municipio = get_post_meta($post->ID, '_proj_municipio', true);
    $periodo = get_post_meta($post->ID, '_proj_periodo', true);
    $investimento = get_post_meta($post->ID, '_proj_investimento', true);
    $populacao = get_post_meta($post->ID, '_proj_populacao', true);
    $tecnologias = get_post_meta($post->ID, '_proj_tecnologias', true);
    
    echo '<style>.biro-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px; } .biro-input { width: 100%; }</style>';
    echo '<div class="biro-grid">';
    echo '<div><label>Município</label><input type="text" name="_proj_municipio" value="' . esc_attr($municipio) . '" class="biro-input" placeholder="Ex: Natal/RN"></div>';
    echo '<div><label>Período</label><input type="text" name="_proj_periodo" value="' . esc_attr($periodo) . '" class="biro-input" placeholder="Ex: 2023 - 2024"></div>';
    echo '<div><label>Investimento</label><input type="text" name="_proj_investimento" value="' . esc_attr($investimento) . '" class="biro-input" placeholder="Ex: R$ 2,4 milhões"></div>';
    echo '<div><label>População Impactada</label><input type="text" name="_proj_populacao" value="' . esc_attr($populacao) . '" class="biro-input"></div>';
    echo '<div style="grid-column: 1 / -1;"><label>Tecnologias (Separadas por vírgula)</label><input type="text" name="_proj_tecnologias" value="' . esc_attr($tecnologias) . '" class="biro-input" placeholder="Ex: IoT, GPS, App Mobile"></div>';
    echo '</div>';

    echo '<h4>KPIs do Projeto (Até 4 métricas)</h4>';
    for ($i = 1; $i <= 4; $i++) {
        $val = get_post_meta($post->ID, "_proj_kpi_{$i}_val", true);
        $lbl = get_post_meta($post->ID, "_proj_kpi_{$i}_lbl", true);
        echo "<div class='biro-grid'>";
        echo "<div><label>KPI $i - Valor (Ex: -42%)</label><input type='text' name='_proj_kpi_{$i}_val' value='" . esc_attr($val) . "' class='biro-input'></div>";
        echo "<div><label>KPI $i - Rótulo (Ex: tempo de espera)</label><input type='text' name='_proj_kpi_{$i}_lbl' value='" . esc_attr($lbl) . "' class='biro-input'></div>";
        echo "</div>";
    }
}

function biro_equipa_meta_callback($post) {
    wp_nonce_field('biro_save_meta', 'biro_meta_nonce');
    $cargo = get_post_meta($post->ID, '_eqp_cargo', true);
    $inst = get_post_meta($post->ID, '_eqp_instituicao', true);
    $proj = get_post_meta($post->ID, '_eqp_projetos_count', true);

    echo '<p><label>Cargo / Função</label><br><input type="text" name="_eqp_cargo" value="' . esc_attr($cargo) . '" style="width:100%;"></p>';
    echo '<p><label>Instituição</label><br><input type="text" name="_eqp_instituicao" value="' . esc_attr($inst) . '" style="width:100%;"></p>';
    echo '<p><label>Nº de Projetos Associados</label><br><input type="number" name="_eqp_projetos_count" value="' . esc_attr($proj) . '" style="width:100px;"></p>';
}

function biro_eventos_meta_callback($post) {
    wp_nonce_field('biro_save_meta', 'biro_meta_nonce');
    $data_inicio = get_post_meta($post->ID, '_evt_data_inicio', true);
    $hora_inicio = get_post_meta($post->ID, '_evt_hora_inicio', true);
    $local = get_post_meta($post->ID, '_evt_local', true);
    $vagas = get_post_meta($post->ID, '_evt_vagas', true);
    $link = get_post_meta($post->ID, '_evt_link_inscricao', true);

    echo '<style>.biro-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px; } .biro-input { width: 100%; }</style>';
    echo '<div class="biro-grid">';
    echo '<div><label>Data de Início</label><input type="date" name="_evt_data_inicio" value="' . esc_attr($data_inicio) . '" class="biro-input"></div>';
    echo '<div><label>Horário (Ex: 08h00 - 17h00)</label><input type="text" name="_evt_hora_inicio" value="' . esc_attr($hora_inicio) . '" class="biro-input"></div>';
    echo '<div><label>Localização / Plataforma</label><input type="text" name="_evt_local" value="' . esc_attr($local) . '" class="biro-input"></div>';
    echo '<div><label>Vagas Disponíveis</label><input type="number" name="_evt_vagas" value="' . esc_attr($vagas) . '" class="biro-input"></div>';
    echo '<div style="grid-column: 1 / -1;"><label>Link de Inscrição</label><input type="url" name="_evt_link_inscricao" value="' . esc_url($link) . '" class="biro-input"></div>';
    echo '</div>';
}

function biro_parceiros_meta_callback($post) {
    wp_nonce_field('biro_save_meta', 'biro_meta_nonce');
    $url = get_post_meta($post->ID, '_parc_url', true);
    echo '<p><label>URL do Parceiro</label><br><input type="url" name="_parc_url" value="' . esc_url($url) . '" style="width:100%;"></p>';
}

// --- Lógica de Gravação ---

function biro_save_meta_data($post_id) {
    if (!isset($_POST['biro_meta_nonce']) || !wp_verify_nonce($_POST['biro_meta_nonce'], 'biro_save_meta')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    $fields = array(
        '_proj_municipio', '_proj_periodo', '_proj_investimento', '_proj_populacao', '_proj_tecnologias',
        '_proj_kpi_1_val', '_proj_kpi_1_lbl', '_proj_kpi_2_val', '_proj_kpi_2_lbl',
        '_proj_kpi_3_val', '_proj_kpi_3_lbl', '_proj_kpi_4_val', '_proj_kpi_4_lbl',
        '_eqp_cargo', '_eqp_instituicao', '_eqp_projetos_count',
        '_evt_data_inicio', '_evt_hora_inicio', '_evt_local', '_evt_vagas', '_evt_link_inscricao',
        '_parc_url', '_pub_autores', '_pub_ano', '_pub_link'
    );

    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, $field, sanitize_text_field($_POST[$field]));
        }
    }
}

// Nova função de callback:
function biro_pub_meta_callback($post) {
    wp_nonce_field('biro_save_meta', 'biro_meta_nonce');
    $autores = get_post_meta($post->ID, '_pub_autores', true);
    $ano     = get_post_meta($post->ID, '_pub_ano', true);
    $link    = get_post_meta($post->ID, '_pub_link', true);

    echo '<p><label>Autores (Ex: Silva, A. et al.)</label><br><input type="text" name="_pub_autores" value="' . esc_attr($autores) . '" style="width:100%;"></p>';
    echo '<p><label>Ano de Publicação</label><br><input type="text" name="_pub_ano" value="' . esc_attr($ano) . '" style="width:100%;"></p>';
    echo '<p><label>Link (URL para Download ou DOI)</label><br><input type="url" name="_pub_link" value="' . esc_url($link) . '" style="width:100%;"></p>';
}


add_action('save_post', 'biro_save_meta_data');