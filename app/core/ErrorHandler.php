<?php
class ErrorHandler
{
    public static function init(): void
    {
        ini_set('display_errors', '0');
        ini_set('log_errors', '1');
        set_error_handler([self::class, 'handleError']);
        set_exception_handler([self::class, 'handleException']);
        register_shutdown_function([self::class, 'handleShutdown']);
    }
    public static function log(string $message): void
    {
        $file = dirname(__DIR__, 2) . '/logs/error.log';
        $dir = dirname($file);
        if (!is_dir($dir)) @mkdir($dir, 0755, true);
        $trace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS);
        $out = '';
        foreach (array_slice($trace, 1, 12) as $i => $f) {
            $out .= sprintf("#%d %s:%s %s()\n", $i, $f['file'] ?? '?', $f['line'] ?? '?', $f['function'] ?? '?');
        }
        @file_put_contents($file, '[' . date('Y-m-d H:i:s') . '] ' . $message . "\n" . $out . str_repeat('-', 60) . "\n", FILE_APPEND | LOCK_EX);
    }
    public static function handleError(int $errno, string $errstr, string $errfile, int $errline): bool
    {
        if (!(error_reporting() & $errno)) return false;
        self::log("PHP ERROR [$errno]: $errstr in $errfile:$errline");
        return true;
    }
    public static function handleException(Throwable $e): void
    {
        self::log('UNCAUGHT ' . get_class($e) . ': ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine() . "\n" . $e->getTraceAsString());
        http_response_code(500);
        if (str_starts_with($_SERVER['REQUEST_URI'] ?? '', '/api/')) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['error' => 'Internal Server Error'], JSON_UNESCAPED_UNICODE);
        } else {
            echo '<h1>Внутренняя ошибка сервера</h1><p>Попробуйте позднее.</p>';
        }
    }
    public static function handleShutdown(): void
    {
        $e = error_get_last();
        if ($e && in_array($e['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
            self::log("FATAL: {$e['message']} in {$e['file']}:{$e['line']}");
        }
    }
}
