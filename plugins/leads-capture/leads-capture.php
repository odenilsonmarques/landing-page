<?php

/**
 * Plugin Name: Leads Capture
 * Description: Plugin para captura de leads.
 * Version: 1.0.0
 * Author: Odenilson
 */

// verifica se o arquivo está sendo executado dentro do ambiente WordPress. Caso alguém tente acessar diretamente o arquivo PHP, a execução será interrompida
if (!defined('ABSPATH')) {
    exit;
}

// Reponsável por carregar o formulário
function leads_form_shortcode()
{
    //Inicia o armazenamento temporário da saida HTML.
    ob_start();

    //Localiza o arquivo responsável pelo formulário
    $template = plugin_dir_path(__FILE__) .  'templates/leads-form.php';

    //Verifica se o arquivo existe antes de incluí-lo.
    if (file_exists($template)) {
        include $template;
    }

    //Recupera o HTML gerado e encerra o buffer
    return ob_get_clean();
}

//Registra o shortcode no wordPress.
add_shortcode('leads_form', 'leads_form_shortcode');



//Responsável por processar o envio do formulário
function process_leads_form()
{
    //Confirma que a requisição utiliza o métido post
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return;
    }

    //verifica a validade do nonce
    check_admin_referer('submit_lead_action', 'lead_nonce');

    //Recupera e sanitiza os dados
    $nome = isset($_POST['nome'])
        ? sanitize_text_field(wp_unslash($_POST['nome']))
        : '';

    $telefone = isset($_POST['telefone'])
        ? sanitize_text_field(wp_unslash($_POST['telefone']))
        : '';

    $email = isset($_POST['email'])
        ? trim(wp_unslash($_POST['email']))
        : '';

    // Verifica se a autorização/política de privacidade foi aceita
    $autorizacao = isset($_POST['autorizacao']) && $_POST['autorizacao'] === '1';

    if (!$autorizacao) {
        $redirect_url = wp_get_referer() ?: home_url('/');
        $redirect_url = wp_validate_redirect($redirect_url, home_url('/'));

        wp_safe_redirect(
            add_query_arg('lead_status', 'consent_required', $redirect_url)
        );
        exit;
    }

    // Valida os campos obrigatórios.
    if (empty($nome) || empty($telefone) || empty($email)) {
        // wp_die('Preencha todos os campos obrigatórios.');
        $redirect_url = wp_get_referer() ?: home_url('/');
        $redirect_url = wp_validate_redirect($redirect_url, home_url('/'));

        wp_safe_redirect(
            add_query_arg('lead_status', 'empty_fields', $redirect_url)
        );

        exit;
    }


    // Remove tudo que não for número e verifica se tem 10 (fixo) ou 11 (celular) dígitos
    $telefone_numeros = preg_replace('/\D/', '', $telefone);

    if (strlen($telefone_numeros) < 10 || strlen($telefone_numeros) > 11) {
        $redirect_url = wp_get_referer() ?: home_url('/');
        $redirect_url = wp_validate_redirect($redirect_url, home_url('/'));

        wp_safe_redirect(
            add_query_arg('lead_status', 'invalid_phone', $redirect_url)
        );
        exit;
    }


    if (! is_email($email)) {
        // wp_die('Informe um endereço de e-mail válido.');
        $redirect_url = wp_get_referer() ?: home_url('/');
        $redirect_url = wp_validate_redirect($redirect_url, home_url('/'));

        wp_safe_redirect(
            add_query_arg('lead_status', 'invalid_email', $redirect_url)
        );

        exit;
    }

    // Obtém acesso ao banco de dados do WordPress.
    global $wpdb;

    // Nome da tabela criada pelo plugin.
    $table_name = $wpdb->prefix . 'leads_capture';

    // Insere o lead na tabela.
    $resultado = $wpdb->insert(
        $table_name,
        array(
            'nome'     => $nome,
            'telefone' => $telefone,
            'email'    => $email,
            'consentimento' => 1,
        ),
        array(
            '%s',
            '%s',
            '%s',
            '%d',
        )
    );

    // Verifica se a inserção foi realizada.
    if (false === $resultado) {
        error_log('Lead Capture: erro ao salvar lead. ' . $wpdb->last_error);

        // wp_die('Não foi possível registrar seus dados. Tente novamente.');
        $redirect_url = wp_get_referer() ?: home_url('/');
        $redirect_url = wp_validate_redirect($redirect_url, home_url('/'));

        wp_safe_redirect(
            add_query_arg('lead_status', 'save_error', $redirect_url)
        );

        exit;
    }

    // Confirma o cadastro.
    // wp_die('Lead cadastrado com sucesso!');
    $redirect_url = wp_get_referer();

    if (!$redirect_url) {
        $redirect_url = home_url('/');
    }

    $redirect_url = wp_validate_redirect($redirect_url, home_url('/'));

    wp_safe_redirect(
        add_query_arg('lead_status', 'success', $redirect_url)
    );

    exit;
}


// Registra a ação para visitantes não autenticados.
add_action('admin_post_nopriv_submit_lead', 'process_leads_form');

// Registra a ação para usuários autenticados.
add_action('admin_post_submit_lead', 'process_leads_form');




/**
 * Cria a tabela de leads durante a ativação do plugin.
 */
function leads_create_table()
{

    global $wpdb;

    // Prefixo das tabelas do WordPress.
    $table_name = $wpdb->prefix . 'leads_capture';

    // Charset e collation utilizados pelo banco do WordPress.
    $charset_collate = $wpdb->get_charset_collate();

    // Estrutura da tabela.
    $sql = "CREATE TABLE {$table_name} (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        nome VARCHAR(255) NOT NULL,
        telefone VARCHAR(30) NOT NULL,
        email VARCHAR(255) NOT NULL,
        consentimento TINYINT(1) NOT NULL DEFAULT 0,
        data_criacao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY  (id)
    ) {$charset_collate};";

    // Disponibiliza a função dbDelta do WordPress.
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';

    // Cria a tabela ou atualiza sua estrutura.
    dbDelta($sql);
}

// Executa a criação quando o plugin é ativado.
register_activation_hook(
    __FILE__,
    'leads_create_table'
);

require_once plugin_dir_path(__FILE__) . 'includes/leads-admin.php';


/**
 * Carrega os arquivos JavaScript do plugin.
 */
function lead_capture_enqueue_scripts()
{
    wp_enqueue_script(
        'lead-form',
        plugin_dir_url(__FILE__) . 'assets/js/lead-form.js',
        array(),
        '1.0.0',
        true
    );
}

add_action('wp_enqueue_scripts', 'lead_capture_enqueue_scripts');
