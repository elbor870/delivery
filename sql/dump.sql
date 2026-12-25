-- Вариант 6: Служба доставки
-- Создайте БД в панели хостинга и выберите её перед импортом,
-- либо раскомментируйте CREATE DATABASE/USE и замените имя БД.
CREATE TABLE IF NOT EXISTS couriers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    phone VARCHAR(30) NOT NULL DEFAULT '',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS orders (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    courier_id INT UNSIGNED NULL,
    delivery_address VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    status ENUM('Новый','В пути','Доставлен','Отменён') NOT NULL DEFAULT 'Новый',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    delivered_at DATETIME NULL,
    CONSTRAINT fk_orders_courier FOREIGN KEY (courier_id)
        REFERENCES couriers(id) ON UPDATE CASCADE ON DELETE SET NULL,
    INDEX idx_orders_status (status),
    INDEX idx_orders_courier (courier_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO couriers (full_name, phone) VALUES
('Иванов Иван Иванович', '+7 900 111-22-33'),
('Петров Пётр Петрович', '+7 900 222-33-44'),
('Сидорова Анна Сергеевна', '+7 900 333-44-55');

INSERT INTO orders (courier_id, delivery_address, price, status, delivered_at) VALUES
(1, 'ул. Ленина, 10', 450.00, 'Доставлен', NOW()),
(1, 'ул. Мира, 25', 520.00, 'Доставлен', NOW()),
(1, 'пр. Победы, 7', 390.00, 'В пути', NULL),
(2, 'ул. Садовая, 4', 610.00, 'Доставлен', NOW()),
(2, 'ул. Центральная, 18', 470.00, 'В пути', NULL),
(3, 'ул. Школьная, 2', 350.00, 'Новый', NULL);

-- Сложный сводный запрос: курьеры + заказы, агрегаты, рейтинг,
-- отбор курьеров минимум с одним заказом через HAVING.
SELECT
    c.id,
    c.full_name,
    COUNT(o.id) AS total_orders,
    SUM(CASE WHEN o.status = 'Доставлен' THEN 1 ELSE 0 END) AS delivered_orders,
    SUM(CASE WHEN o.status = 'В пути' THEN 1 ELSE 0 END) AS in_transit_orders,
    COALESCE(SUM(o.price), 0) AS total_order_value,
    ROUND(
        SUM(CASE WHEN o.status = 'Доставлен' THEN 1 ELSE 0 END)
        / NULLIF(COUNT(o.id), 0) * 5, 2
    ) AS courier_rating
FROM couriers c
LEFT JOIN orders o ON o.courier_id = c.id
GROUP BY c.id, c.full_name
HAVING COUNT(o.id) >= 1
ORDER BY courier_rating DESC, total_orders DESC;
