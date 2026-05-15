<?php

namespace App\Core;

class Response
{
    public static function json(array $payload, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    public static function redirect(string $location): void
    {
        if (strpos($location, 'http://') !== 0 && strpos($location, 'https://') !== 0 && strpos($location, '/') === 0) {
            $location = self::basePath() . $location;
        }

        header('Location: ' . $location);
        exit;
    }

    public static function basePath(): string
    {
        $documentRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '';
        $projectRoot = realpath(dirname(__DIR__, 2)) ?: '';

        $documentRoot = str_replace('\\', '/', $documentRoot);
        $projectRoot = str_replace('\\', '/', $projectRoot);

        if ($documentRoot === '' || strpos($projectRoot, $documentRoot) !== 0) {
            return '';
        }

        $base = substr($projectRoot, strlen($documentRoot));
        $base = str_replace('\\', '/', $base);

        return $base === '/' ? '' : rtrim($base, '/');
    }
}
