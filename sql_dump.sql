-- ============================================
-- Вариант 6: Служба доставки
-- ============================================

CREATE DATABASE IF NOT EXISTS delivery_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE delivery_db;

-- Курьеры
CREATE TABLE couriers (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    full_name     VARCHAR(150) NOT NULL,
    phone         VARCHAR(30)  NOT NULL,
    vehicle_type  ENUM('bike','car','scooter') NOT NULL DEFAULT 'bike',
    rating        DECIMAL(3,2) NOT NULL DEFAULT 0.00,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Заказы
CREATE TABLE orders (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    courier_id     INT NOT NULL,
    customer_name  VARCHAR(150) NOT NULL,
    address        VARCHAR(255) NOT NULL,
    status         ENUM('new','in_progress','delivered','cancelled')
                   NOT NULL DEFAULT 'new',
    price          DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_orders_courier
        FOREIGN KEY (courier_id) REFERENCES couriers(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Демо-данные
INSERT INTO couriers (full_name, phone, vehicle_type, rating) VALUES
('Иван Петров',   '+79990001122', 'car',     4.80),
('Анна Смирнова', '+79990003344', 'bike',    4.50),
('Олег Кузнецов', '+79990005566', 'scooter', 3.90);

INSERT INTO orders (courier_id, customer_name, address, status, price) VALUES
(1, 'Мария Иванова',  'ул. Ленина, 10',    'in_progress', 450.00),
(1, 'Пётр Сидоров',   'пр. Мира, 5',       'delivered',   620.50),
(2, 'Елена Орлова',   'ул. Гагарина, 7',   'new',         380.00),
(2, 'Дмитрий Волков', 'ул. Пушкина, 3',    'in_progress', 510.00),
(3, 'Светлана Ким',   'ул. Садовая, 12',   'cancelled',   290.00),
(3, 'Артём Белов',    'ул. Лесная, 8',     'delivered',   700.00);

-- ============================================
-- СЛОЖНЫЙ SQL-ЗАПРОС (JOIN + GROUP BY + HAVING)
-- Сводка по курьерам: кол-во заказов, сумма, средний рейтинг
-- ============================================
SELECT
    c.id,
    c.full_name,
    c.vehicle_type,
    c.rating,
    COUNT(o.id)             AS total_orders,
    COALESCE(SUM(o.price),0) AS total_revenue,
    ROUND(AVG(o.price), 2)  AS avg_order_price
FROM couriers c
LEFT JOIN orders o ON o.courier_id = c.id
GROUP BY c.id, c.full_name, c.vehicle_type, c.rating
HAVING total_orders >= 1
ORDER BY total_revenue DESC;
