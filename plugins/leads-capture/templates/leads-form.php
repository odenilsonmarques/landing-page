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
                maxlength="15"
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
                required>
        </div>

        <button type="submit" class="btn btn-primary">
            Solicitar simulação
        </button>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

    const telefone = document.getElementById('telefone');

    telefone.addEventListener('input', function () {

        let numeros = this.value.replace(/\D/g, '').slice(0, 11);

        if (numeros.length > 2) {

            const ddd = numeros.slice(0, 2);
            const numero = numeros.slice(2);

            if (numero.length > 8) {
                numeros = `(${ddd}) ${numero.slice(0, 5)}-${numero.slice(5)}`;

            } else if (numero.length > 4) {
                numeros = `(${ddd}) ${numero.slice(0, 4)}-${numero.slice(4)}`;

            } else {
                numeros = `(${ddd}) ${numero}`;
            }

        } else if (numeros.length > 0) {
            numeros = `(${numeros}`;
        }

        this.value = numeros;

        });

    });
</script>