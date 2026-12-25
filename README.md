# Служба доставки — вариант 6

Учебный backend на PHP 8.x + MySQL + PDO, ООП и MVC. Сторонние пакеты не используются.

## Возможности
- CRUD курьеров и заказов: список, создание, просмотр и редактирование.
- Фильтр заказов по статусу «В пути».
- Рейтинг курьера = (количество доставленных заказов / все его заказы) × 5. Это учебная формула, поскольку в задании не задана шкала оценок клиентов.
- Недавно просмотренные заказы в `$_SESSION`.
- Callback высшего порядка `transformRows(array $rows, callable $callback)`.
- GET API `/api/orders` с Bearer-токеном.
- CSRF-токен для форм, prepared statements, экранирование HTML.
- Логирование ошибок и stack trace в `logs/error.log`.

## Установка на виртуальный хостинг
1. Создайте MySQL-БД и пользователя в панели хостинга.
2. Импортируйте `sql/dump.sql` через phpMyAdmin в созданную БД.
3. В `config/db.php` укажите `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`.
4. В `config/app.php` замените `API_TOKEN` на длинный случайный секрет.
5. Для варианта, соответствующего условию `index.php` в `public_html`, загрузите содержимое корня этого проекта в `public_html`. В корне уже есть `index.php`, `.htaccess` и `assets/`. Каталоги `app`, `config`, `views`, `logs`, `sql` должны находиться рядом с ним.
6. Альтернатива: настройте DocumentRoot домена на каталог `public/`; тогда внутренние каталоги проекта должны оставаться на уровень выше.
7. Убедитесь, что PHP 8.x и расширение PDO MySQL включены. Права `logs/` и `uploads/`: сначала 755; если хостинг не даёт писать, используйте рекомендованные хостингом права/владельца (777 — только как крайняя временная мера).
8. Откройте `/orders/list`, добавьте курьера и заказ.

## API
Только GET:
```bash
curl -H "Authorization: Bearer CHANGE_THIS_TOKEN_TO_A_LONG_RANDOM_SECRET" https://example.com/api/orders
```
Без токена вернётся HTTP 401. Другие методы — HTTP 405.

## SQL-отчёт
В конце `sql/dump.sql` находится запрос с `LEFT JOIN`, `COUNT`, `SUM`, `CASE`, `GROUP BY`, `HAVING` и вычислением рейтинга. Для демонстрации выделите и выполните его отдельно в phpMyAdmin после создания таблиц.

## Git — демонстрация экзаменатору
В архив включена локальная Git-история с коммитом `Initial MVC delivery project`, отдельным коммитом `Add secured JSON orders API` в ветке `feature/api` и merge-коммитом в `main`. Для показа выполните `git log --oneline --graph --all`. Команды для повторения процесса с нуля (если вы удалите каталог `.git`):
```bash
git init
git add .
git commit -m "Initial MVC delivery project"
git branch -M main
git checkout -b feature/api
# API уже реализован в app/controllers/ApiController.php и маршрут /api/orders
git add app/controllers/ApiController.php index.php public/index.php
git commit -m "Add secured JSON orders API"
git checkout main
git merge feature/api
git log --oneline --graph --all
```
Если экзаменатор требует, чтобы API создавался именно после начального коммита, сначала сделайте initial commit без ApiController и без API-маршрута, затем добавьте их в feature/api и закоммитьте.

## Проверка логирования
На тестовом стенде временно вызовите необработанное исключение или ошибку в контроллере, откройте страницу и проверьте `logs/error.log`. После проверки удалите тестовую ошибку. Stack trace посетителю не показывается.

## Важные замечания
- Не публикуйте `config/db.php`, токен API и `logs/error.log`.
- В PHP-файлах используются UTF-8.
- Перед сдачей проверьте создание/редактирование курьера и заказа, фильтр «В пути», API с неверным и верным токеном.
