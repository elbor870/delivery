<?php
function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function old(string $key, string $default = ''): string { return e($_POST[$key] ?? $default); }
/** Функция высшего порядка: применяет callback к каждому элементу результата БД. */
function transformRows(array $rows, callable $callback): array { return array_map($callback, $rows); }
function csrfToken(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verifyCsrf(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['_csrf'] ?? '')) {
        http_response_code(419); exit('Сессия формы истекла. Вернитесь назад и повторите.');
    }
}
