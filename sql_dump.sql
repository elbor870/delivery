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
