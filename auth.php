<?php

function get_env_value(array $keys, string $default = ''): string
{
    foreach ($keys as $key) {
        $value = getenv($key);
        if ($value !== false && $value !== '') {
            return (string) $value;
        }
    }

    return $default;
}

function is_https_request(): bool
{
    if (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off') {
        return true;
    }

    if (isset($_SERVER['SERVER_PORT']) && (string) $_SERVER['SERVER_PORT'] === '443') {
        return true;
    }

    $forwardedProto = $_SERVER['HTTP_X_FORWARDED_PROTO'] ?? $_SERVER['HTTP_X_FORWARDED_PROTOCOL'] ?? '';

    return stripos((string) $forwardedProto, 'https') === 0;
}

function get_cookie_options(int $expires): array
{
    return [
        'expires' => $expires,
        'path' => '/',
        'secure' => is_https_request(),
        'httponly' => true,
        'samesite' => 'Lax',
    ];
}

function set_app_cookie(string $name, string $value, int $expires): void
{
    setcookie($name, $value, get_cookie_options($expires));
    $_COOKIE[$name] = $value;
}

function clear_app_cookie(string $name): void
{
    setcookie($name, '', get_cookie_options(time() - 3600));
    unset($_COOKIE[$name]);
}

function get_auth_secret(): string
{
    return get_env_value(
        ['APP_KEY', 'AUTH_SECRET', 'SESSION_SECRET'],
        'passivo-local-dev-secret'
    );
}

function base64url_encode_string(string $value): string
{
    return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
}

function base64url_decode_string(string $value): string
{
    $padding = strlen($value) % 4;
    if ($padding !== 0) {
        $value .= str_repeat('=', 4 - $padding);
    }

    return (string) base64_decode(strtr($value, '-_', '+/'));
}

function sign_payload(array $payload): string
{
    $json = json_encode($payload, JSON_UNESCAPED_SLASHES);
    $encodedPayload = base64url_encode_string($json === false ? '{}' : $json);
    $signature = hash_hmac('sha256', $encodedPayload, get_auth_secret());

    return $encodedPayload . '.' . $signature;
}

function verify_signed_payload(string $value): ?array
{
    $parts = explode('.', $value, 2);
    if (count($parts) !== 2) {
        return null;
    }

    [$encodedPayload, $providedSignature] = $parts;
    $expectedSignature = hash_hmac('sha256', $encodedPayload, get_auth_secret());

    if (!hash_equals($expectedSignature, $providedSignature)) {
        return null;
    }

    $decoded = json_decode(base64url_decode_string($encodedPayload), true);

    return is_array($decoded) ? $decoded : null;
}

function login_user(array $user): void
{
    $issuedAt = time();
    $expiresAt = $issuedAt + (int) get_env_value(['AUTH_TTL_SECONDS'], '28800');

    $payload = [
        'id' => (int) ($user['id'] ?? 0),
        'usuario' => (string) ($user['usuario'] ?? ''),
        'nome' => (string) ($user['nome'] ?? $user['usuario'] ?? 'Administrador'),
        'iat' => $issuedAt,
        'exp' => $expiresAt,
    ];

    set_app_cookie('passivo_auth', sign_payload($payload), $expiresAt);
}

function get_logged_in_user(): ?array
{
    $rawCookie = $_COOKIE['passivo_auth'] ?? '';
    if ($rawCookie === '') {
        return null;
    }

    $payload = verify_signed_payload($rawCookie);
    if ($payload === null) {
        clear_app_cookie('passivo_auth');
        return null;
    }

    if (!isset($payload['exp']) || (int) $payload['exp'] < time()) {
        clear_app_cookie('passivo_auth');
        return null;
    }

    return $payload;
}

function require_login(): array
{
    $user = get_logged_in_user();

    if ($user === null) {
        header('Location: index.php');
        exit();
    }

    return $user;
}

function logout_user(): void
{
    clear_app_cookie('passivo_auth');
}

function set_flash_message(string $message, string $type = 'error'): void
{
    $payload = [
        'message' => $message,
        'type' => $type,
    ];

    set_app_cookie('passivo_flash', base64url_encode_string(json_encode($payload) ?: '{}'), time() + 300);
}

function pop_flash_message(): ?array
{
    $rawFlash = $_COOKIE['passivo_flash'] ?? '';
    if ($rawFlash === '') {
        return null;
    }

    clear_app_cookie('passivo_flash');
    $decoded = json_decode(base64url_decode_string($rawFlash), true);

    return is_array($decoded) ? $decoded : null;
}
