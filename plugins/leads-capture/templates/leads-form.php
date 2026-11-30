<?php

if (!defined('ABSPATH')) {
    exit;
}

// Carrega as mensagens e recupera o status.
require plugin_dir_path(__FILE__) . 'lead-messages.php';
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

    <?php
    // Exibe o modal caso exista uma mensagem válida.
    require plugin_dir_path(__FILE__) . 'lead-modal.php';
    ?>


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
                placeholder="(98) 9999-9999"
                minlength="14"
                maxlength="15"
                pattern="\(\d{2}\)\s\d{4,5}-\d{4}"
                title="Informe o DDD e o número completo, ex: (98) 99999-9999"
                inputmode="numeric"
                autocomplete="tel"
                required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">E-mail</label>
            <input
                type="email"
                name="email"
                id="email"
                class="form-control"
                pattern="[^@\s]+@[^@\s]+\.[^@\s]{2,}"
                title="Informe um e-mail completo, ex: seunome@gmail.com"
                required>
        </div>

        <div class="mb-3 form-check">
            <input
                type="checkbox"
                name="autorizacao"
                id="autorizacao"
                value="1"
                class="form-check-input"
                required>
            <label for="autorizacao" class="form-check-label small text-secondary">
                Autorizo o contato por telefone ou e-mail para apresentação das soluções e declaro que li e concordo com a
                <a href="<?php echo esc_url(get_privacy_policy_url() ?: home_url('/politica-de-privacidade')); ?>" target="_blank" rel="noopener noreferrer">
                    Política de Privacidade
                </a>. *
            </label>
        </div>

        <button type="submit" class="btn btn-primary">
            Solicitar simulação
        </button>
    </form>
</div>