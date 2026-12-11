<?php

class Database
{
    private PDO $pdo;

    public function __construct(array $dbConfig)
    {
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            $dbConfig['host'],
            $dbConfig['name'],
            $dbConfig['charset']
        );

        $options = [
            // Выбрасывать исключения при ошибках SQL
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            // Возвращать данные из БД в виде ассоциативных массивов ['column' => 'value']
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            // Использовать реальные подготовленные запросы (защита от SQL-инъекций)
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $this->pdo = new PDO($dsn, $dbConfig['user'], $dbConfig['pass'], $options);
        } catch (PDOException $e) {
            // В продакшене не выводим детали ошибки подключения наружу
            die('Ошибка подключения к базе данных. Проверьте настройки в .env');
        }
    }

    /**
     * Возвращает объект PDO для выполнения запросов.
     */
    public function getConnection(): PDO
    {
        return $this->pdo;
    }
}
