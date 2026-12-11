<?php

/**
 * Простая функция для чтения файла .env без использования сторонних библиотек.
 */
function loadEnv(string $filePath): array
{
    if (!file_exists($filePath)) {
        die('Ошибка: Файл конфигурации .env не найден. Скопируйте .env.example в .env и заполните его.');
    }

    $env = [];
    // Читаем файл построчно, игнорируя пустые строки
    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        $line = trim($line);

        // Пропускаем комментарии, начинающиеся с #
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }

        // Разделяем строку по первому знаку '='
        if (str_contains($line, '=')) {
            [$name, $value] = explode('=', $line, 2);
            $name = trim($name);
            // Убираем возможные кавычки вокруг значения
            $value = trim($value, " \t\n\r\0\x0B\"'");
            $env[$name] = $value;
        }
    }

    return $env;
}

// Загружаем .env из корня проекта
$env = loadEnv(__DIR__ . '/../.env');

// Возвращаем структурированный массив конфигурации
return [
    'db' => [
        'host'    => $env['DB_HOST'] ?? 'localhost',
        'name'    => $env['DB_NAME'] ?? '',
        'user'    => $env['DB_USER'] ?? '',
        'pass'    => $env['DB_PASS'] ?? '',
        'charset' => 'utf8mb4',
    ],
    'app_url' => $env['APP_URL'] ?? '',
    'oauth' => [
        'yandex' => [
            'client_id'     => $env['YANDEX_CLIENT_ID'] ?? '',
            'client_secret' => $env['YANDEX_CLIENT_SECRET'] ?? '',
            'redirect_uri'  => $env['YANDEX_REDIRECT_URI'] ?? '',
        ],
        'google' => [
            'client_id'     => $env['GOOGLE_CLIENT_ID'] ?? '',
            'client_secret' => $env['GOOGLE_CLIENT_SECRET'] ?? '',
            'redirect_uri'  => $env['GOOGLE_REDIRECT_URI'] ?? '',
        ],
        'vk' => [
            'client_id'     => $env['VK_CLIENT_ID'] ?? '',
            'client_secret' => $env['VK_CLIENT_SECRET'] ?? '',
            'redirect_uri'  => $env['VK_REDIRECT_URI'] ?? '',
        ],
    ],
];
