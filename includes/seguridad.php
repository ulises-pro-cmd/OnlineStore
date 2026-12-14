<?php
// Utilidades comunes para proteger formularios y solicitudes administrativas.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function token_csrf(): string
{
    if (empty($_SESSION['token_csrf'])) {
        $_SESSION['token_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['token_csrf'];
}

function validar_token_csrf(?string $token): bool
{
    return is_string($token) && !empty($_SESSION['token_csrf'])
        && hash_equals($_SESSION['token_csrf'], $token);
}

function exigir_administrador(): void
{
    if (!isset($_SESSION['usuario_id']) || ($_SESSION['rol'] ?? '') !== 'admin') {
        http_response_code(403);
        exit('Acceso no autorizado.');
    }
}
