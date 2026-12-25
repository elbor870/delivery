<?php
namespace App\Core;

class ErrorHandler
{
    public static function register(): void
    {
        ini_set('display_errors', '0');
        ini_set('log_errors', '1');
        error_reporting(E_ALL);

        set_error_handler([self::class, 'handleError']);
        set_exception_handler([self::class, 'handleException']);
        register_shutdown_function([self::class, 'handleShutdown']);
    }

    public static function handleError(int $errno, string $errstr, string $errfile, int $errline): bool
    {
        self::log("ERROR [$errno] $errstr in $errfile:$errline");
        return true;
    }

    public static function handleException(\Throwable $e): void
    {
        self::log(
            "EXCEPTION: " . $e->getMessage() .
            "\nFile: " . $e->getFile() . ":" . $e->getLine() .
            "\nTrace:\n" . $e->getTraceAsString()
        );
        http_response_code(500);
        echo "<h1>Внутренняя ошибка сервера</h1><p>Попробуйте позже.</p>";
        exit;
    }

    public static function handleShutdown(): void
    {
        $err = error_get_last();
        if ($err && in_array($err['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
            self::log("FATAL: {$err['message']} in {$err['file']}:{$err['line']}");
            http_response_code(500);
            echo "<h1>Внутренняя ошибка сервера</h1>";
        }
    }

    public static function log(string $message): void
    {
        $dir = dirname(__DIR__, 2) . '/logs';
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }
        $file = $dir . '/error.log';
        $line = '[' . date('Y-m-d H:i:s') . '] ' . $message . PHP_EOL;
        @file_put_contents($file, $line, FILE_APPEND | LOCK_EX);
    }
}
