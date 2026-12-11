<?php

if (! defined('ABSPATH')) {
    exit;
}

/**
 * Registra o menu de gerenciamento de leads.
 */
function leads_register_admin_menu()
{

    add_menu_page(
        'Gerenciar Leads',
        'Leads',
        'manage_options',
        'lead-capture',
        'leads_render_admin_page',
        'dashicons-groups',
        26
    );
}

/**
 * Exibe a página administrativa.
 */

function leads_render_admin_page()
{

    // Confere se o usuário pode administrar o WordPress.
    if (! current_user_can('manage_options')) {
        wp_die('Você não tem permissão para acessar esta página.');
    }

    global $wpdb;

    $table_name = $wpdb->prefix . 'leads_capture';

    // Busca os leads mais recentes primeiro.
    $leads = $wpdb->get_results(
        "SELECT id, nome, telefone, email, consentimento ,data_criacao
         FROM {$table_name}
         ORDER BY id DESC"
    );

    $export_url = wp_nonce_url(
        admin_url('admin-post.php?action=export_leads_csv'),
        'export_leads_csv'
    );

?>


    <div class="wrap">
        <h1 class="wp-heading-inline">Gerenciar Leads</h1>

        <?php if (!empty($leads)) : ?>
            <a href="<?php echo esc_url($export_url); ?>" class="page-title-action">
                Exportar CSV
            </a>
        <?php endif; ?>

        <hr class="wp-header-end">

        <p>Contatos recebidos pela landing page.</p>

        <?php if (empty($leads)) : ?>

            <p>Nenhum lead cadastrado ainda.</p>

        <?php else : ?>

            <table class="widefat striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Telefone</th>
                        <th>E-mail</th>
                        <th>Consentimento</th>
                        <th>Data do cadastro</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($leads as $lead) : ?>
                        <tr>
                            <td><?php echo esc_html($lead->id); ?></td>
                            <td><?php echo esc_html($lead->nome); ?></td>
                            <td><?php echo esc_html($lead->telefone); ?></td>
                            <td><?php echo esc_html($lead->email); ?></td>
                            <td>
                                <?php echo !empty($lead->consentimento) ? 'Autorizado' : 'Não registrado'; ?>
                            </td>
                            <td><?php echo esc_html($lead->data_criacao); ?></td>

                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php endif; ?>
    </div>

<?php
}


add_action('admin_menu', 'leads_register_admin_menu');



/**
 * Exporta os leads cadastrados para um arquivo CSV.
 */
function leads_handle_export_csv()
{
    // Verifica permissão de administrador.
    if (!current_user_can('manage_options')) {
        wp_die('Você não tem permissão para realizar esta ação.');
    }

    // Valida o nonce da requisição.
    check_admin_referer('export_leads_csv');

    global $wpdb;
    $table_name = $wpdb->prefix . 'leads_capture';

    $leads = $wpdb->get_results(
        "SELECT id, nome, telefone, email, consentimento, data_criacao
         FROM {$table_name}
         ORDER BY id DESC",
        ARRAY_A
    );

    // Limpa qualquer saída anterior para evitar corromper o arquivo CSV.
    if (ob_get_length()) {
        ob_end_clean();
    }

    $filename = 'leads-' . wp_date('Y-m-d-His') . '.csv';

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Pragma: no-cache');
    header('Expires: 0');

    $output = fopen('php://output', 'w');

    // Adiciona o BOM UTF-8 para o Excel reconhecer acentos corretamente.
    fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

    // Cabeçalho das colunas (usando ';' como separador padrão do Excel PT-BR).
    fputcsv($output, array('ID', 'Nome', 'Telefone', 'E-mail', 'Consentimento LGPD', 'Data do Cadastro'), ';');

    if (!empty($leads)) {
        foreach ($leads as $lead) {
            fputcsv(
                $output,
                array(
                    $lead['id'],
                    $lead['nome'],
                    $lead['telefone'],
                    $lead['email'],
                    !empty($lead['consentimento']) ? 'Autorizado' : 'Não registrado',
                    $lead['data_criacao'],
                ),
                ';'
            );
        }
    }

    fclose($output);
    exit;
}

add_action('admin_post_export_leads_csv', 'leads_handle_export_csv');

