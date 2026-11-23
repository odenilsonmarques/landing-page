<?php

if (!defined('ABSPATH')) {
    exit;
}

// Verifica se existe uma mensagem para o status recebido.
if (!isset($messages[$status])) {
    return;
}

?>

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