<?php

if (!defined('ABSPATH')) {
    exit;
}

// Recupera o status enviado pela URL.
$status = isset($_GET['lead_status'])
    ? sanitize_key(wp_unslash($_GET['lead_status']))
    : '';

// Array de mensagens.
$messages = [
    'success' => [
        'title' => 'Cadastro realizado!',
        'text' => 'Seus dados foram recebidos e registrados com sucesso.'
    ],

    'empty_fields' => [
        'title' => 'Atenção!',
        'text' => 'Preencha todos os campos obrigatórios.'
    ],

    'invalid_phone' => [
        'title' => 'Telefone inválido!',
        'text' => 'Informe um número de telefone válido com DDD.'
    ],

    'invalid_email' => [
        'title' => 'E-mail inválido!',
        'text' => 'Informe um endereço de e-mail válido.'
    ],

    'save_error' => [
        'title' => 'Não foi possível concluir!',
        'text' => 'Não foi possível registrar seus dados. Tente novamente.'
    ],

    'consent_required' => [
        'title' => 'Autorização obrigatória!',
        'text'  => 'Você precisa autorizar o contato e concordar com a Política de Privacidade.'
    ],
];
