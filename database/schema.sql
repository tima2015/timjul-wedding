-- Таблица авторизованных пользователей (гостей)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    oauth_provider VARCHAR(20) NOT NULL COMMENT 'Провайдер: yandex, google, vk',
    oauth_id VARCHAR(255) NOT NULL COMMENT 'Уникальный ID пользователя у провайдера',
    email VARCHAR(255) NULL,
    avatar_url VARCHAR(500) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    -- Уникальная пара, чтобы один и тот же человек не регистрировался дважды
    UNIQUE KEY unique_oauth_user (oauth_provider, oauth_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Таблица с ответами на анкету приглашения
CREATE TABLE IF NOT EXISTS guest_responses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    -- Дополнительные поля для вопросов (можно расширять по мере верстки формы)
    is_attending TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1 - придет, 0 - не придет',
    comment TEXT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    -- Связь с таблицей пользователей
    CONSTRAINT fk_guest_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
