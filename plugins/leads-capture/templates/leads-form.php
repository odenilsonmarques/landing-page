<?php

if (!defined('ABSPATH')) {
    exit;
}
// Recupera o status enviado pela URL.
$status = isset($_GET['lead_status'])
    ? sanitize_key(wp_unslash($_GET['lead_status']))
    : '';

//Array de mensagens
$messages = [
    'success' => [
        'title' => 'Cadastro realizado!',
        'text' => 'Seus dados foram recebidos e registrados com sucesso.'
    ],

    'empty_fields' => [
        'title' => 'Atenção!',
        'text' => 'Preencha todos os campos obrigatórios.'
    ],

    'invalid_email' => [
        'title' => 'E-mail inválido!',
        'text' => 'Informe um endereço de e-mail válido.'
    ],

    'save_error' => [
        'title' => 'Não foi possível concluir!',
        'text' => 'Não foi possível registrar seus dados. Tente novamente.'
    ]
];

?>

<div class="lead-form bg-white rounded-4 p-4 p-md-5 shadow">
    <div class="mb-4">
        <h3 class="fw-bold mb-2" style="color: #002048;">
            Solicite sua consultoria
        </h3>

        <p class="text-secondary mb-0">
            Preencha seus dados e receba atendimento personalizado
            para proteger sua casa.
        </p>
    </div>

    <!-- modal  -->
    <?php if (isset($messages[$status])) : ?>

        <div class="modal fade" id="leadResponseModal" tabindex="-1" aria-labelledby="leadResponseModalLabel" aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered">

                <div class="modal-content">

                    <div class="modal-header">

                        <h5 class="modal-title" id="leadResponseModalLabel">
                            <?php echo esc_html($messages[$status]['title']); ?>
                        </h5>

                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>

                    </div>

                    <div class="modal-body text-center py-4">

                        <i class="bi <?php echo esc_attr($messages[$status]['icon']); ?> text-<?php echo esc_attr($messages[$status]['type']); ?> fs-1 mb-3"></i>

                        <p class="mb-0">
                            <?php echo esc_html($messages[$status]['text']); ?>
                        </p>

                    </div>

                    <div class="modal-footer justify-content-center">

                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Fechar
                        </button>

                    </div>

                </div>

            </div>

        </div>

    <?php endif; ?>

    <?php if (isset($messages[$status])) : ?>

        <script>
            document.addEventListener('DOMContentLoaded', function() {

                const modalElement = document.getElementById('leadResponseModal');

                const leadModal = new bootstrap.Modal(modalElement);

                leadModal.show();

                const url = new URL(window.location.href);

                url.searchParams.delete('lead_status');

                window.history.replaceState({}, document.title, url);

            });
        </script>

    <?php endif; ?>


    <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">

        <!-- Identifica a ação que será processada pelo wordPress -->
        <input type="hidden" name="action" value="submit_lead">

        <!-- Gera o campo nonce para proteção do formulario -->
        <?php wp_nonce_field('submit_lead_action', 'lead_nonce') ?>

        <div class="mb-3">
            <label for="nome" class="form-label">Nome</label>
            <input
                type="text"
                name="nome"
                id="nome"
                class="form-control"
                required>
        </div>

        <div class="mb-3">
            <label for="telefone" class="form-label">Telefone</label>
            <input
                type="tel"
                name="telefone"
                id="telefone"
                class="form-control"
                required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">E-mail</label>
            <input
                type="email"
                name="email"
                id="email"
                class="form-control"
                required>
        </div>

        <button type="submit" class="btn btn-primary">
            Solicitar simulação
        </button>
    </form>
</div>