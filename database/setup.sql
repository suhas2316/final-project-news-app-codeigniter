CREATE DATABASE IF NOT EXISTS `ci4tutorial` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `ci4tutorial`;

CREATE TABLE IF NOT EXISTS `users` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(150) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `created_at` DATETIME NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `news` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(128) NOT NULL,
    `slug` VARCHAR(128) NOT NULL UNIQUE,
    `category` VARCHAR(64) NOT NULL DEFAULT 'TECHNOLOGY',
    `body` TEXT NOT NULL,
    `image_url` TEXT NULL,
    `created_at` DATETIME NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `news` (`title`, `slug`, `category`, `body`, `image_url`, `created_at`) VALUES
(
    'The Future of Smartphones: What''s Next?',
    'the-future-of-smartphones-whats-next',
    'GADGETS',
    'Smartphone technology continues to evolve through improved cameras, faster processors and smarter software.',
    'https://images.openai.com/static-rsc-4/8Hvwk5FsjznqFzrOa8nj-qnQZXyqtu-dWk0yc50LaYygUFKvbvSKbLw9OXlr-Fs2JjTTOdzUrUMGhBVSofG4wcShHTWtzAP1tTfPTKrAiEaTHcl9dUUuT_mpEvh2pWrfA5TCJTiej_-pmJrLEQ3x9FvR2LY9wF_tOtghW7XP3LE?purpose=inline',
    '2026-12-09 10:00:00'
),
(
    'Renewable Energy: Building a Cleaner Future',
    'renewable-energy-building-a-cleaner-future',
    'SCIENCE',
    'Solar and wind energy are helping communities explore cleaner alternatives to traditional energy sources.',
    'https://images.openai.com/static-rsc-4/OlkdS0DEpp2V9aUlx7sI5vsZhIjsuibIdFwWfflJqvRdQqYUCb-97U9gLaNgBPQHea_XLqqCk0NPKK6QUWSyFaDCQkuXsbuc5yUsK8BZja9e_ApzMVSbU-FFKMq4mAJwmnVwWQYvQ0uzWkVkx6rdF4d7RUVl8W3Kw3FqpjV1n7M?purpose=inline',
    '2026-12-10 10:00:00'
),
(
    'How Artificial Intelligence Is Changing Everyday Life',
    'how-artificial-intelligence-is-changing-everyday-life',
    'TECHNOLOGY',
    'AI is becoming part of everyday life, from smart assistants to online recommendations and educational tools.',
    'https://images.openai.com/static-rsc-4/2dBjCX6J0qcbaMqj1_bs374d5Oo0CR7mBHdgOR9nkcv8ZfkXlI5Bn2lbmwW5deBp1w3pRsxEhRwHhJ8CZNaCeW3wSoPp6HM4QLCk0PHz1jOVDJxTjE2MVOLBk6aMuFQbiE-nbKo2mZ3G08oI8sRuZ91hdn521jXpOCRH1zN_Rik?purpose=inline',
    '2026-12-11 10:00:00'
);
