<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function requireLogin(bool $json = false): void
{
    if (isset($_SESSION['usuario_id'])) {
        return;
    }

    if ($json) {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['error' => 'Não autorizado']);
        exit;
    }

    header('Location: /FISIO/projeto_fisio_api/login/index.php');
    exit;
}
