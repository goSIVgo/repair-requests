# Ремонтная служба
================
Веб-приложение для приёма и обработки заявок в ремонтную службу.
Диспетчер назначает мастеров, мастера выполняют заявки.

# Как запустить
-------------
Самый простой способ — через Docker Compose:

    docker compose up -d


    [После запуска открывай в браузере:](http://localhost:8080)

Если хочешь запустить без Docker — нужно:
- PHP 8.1+
- Composer
- SQLite (уже есть в проекте)

**Команды:**

    composer install
    cp .env.example .env
    php artisan key:generate
    php artisan migrate --seed
    php artisan serve

---

# Тестовые пользователи
---------------------
После установки в базе уже есть три пользователя.  
Пароль не нужен — вход через выпадающий список на странице `/login`.

| Имя               | Роль       |
|-------------------|------------|
| Иванов Иван       | диспетчер  |
| Петров Пётр       | мастер     |
| Сидоров Сидор     | мастер     |

Вход: просто выбери нужного пользователя из списка.
---
# Что умеет приложение
--------------------
▸ Авторизованные пользователи (диспетчер и мастера) могут создавать заявки:
   — имя клиента, телефон, адрес, описание
▸ Диспетчер видит все заявки, может:
   • фильтровать по статусу
   • назначить мастера
   • отменить заявку
▸ Мастер видит только свои заявки, может:
   • взять в работу
   • завершить

Статусы заявок:
    new         — новая, ждёт мастера
    assigned    — назначен мастер
    in_progress — в работе
    done        — выполнена
    canceled    — отменена

---

# Структура проекта
```
repair-requests/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── DispatcherController.php
│   │   │   ├── RequestController.php
│   │   │   └── WorkerController.php
│   │   └── Middleware/
│   │       └── CheckRole.php
│   └── Models/
│       ├── Request.php
│       └── User.php
├── database/
│   ├── factories/
│   │   ├── RequestFactory.php      # для тестов
│   │   └── UserFactory.php          # для тестов
│   ├── migrations/                   # структура БД
│   ├── seeders/                       # тестовые данные
│   └── database.sqlite                # БД проекта
├── public/
│   └── images/
│       └── background.webp            # фон для страницы входа
├── resources/
│   └── views/
│       ├── dispatcher/
│       │   └── index.blade.php
│       ├── worker/
│       │   └── index.blade.php
│       ├── create-request.blade.php
│       └── login.blade.php
├── routes/
│   └── web.php                         # все маршруты
├── tests/
│   └── Feature/
│       ├── DispatcherTest.php          # тесты диспетчера (3 теста)
│       ├── RaceConditionTest.php       # тест защиты от гонки
│       └── RequestCreationTest.php     # тест создания заявки (3 теста)
├── .env.example
├── docker-compose.yml
├── DECISIONS.md                         # архитектурные решения (7 пунктов)
├── PROMPTS.md                            # история запросов к AI
├── race_test.sh                           # скрипт для проверки гонки (опционально)
└── README.md                              # этот файл
```

# Защита от гонки (race condition)
--------------

Действие **«Взять в работу»** защищено от параллельных запросов с помощью 
транзакции БД и блокировки строки (`lockForUpdate()`).

**!!!ВНИМАНИЕ**
Из-за CSRF-защиты Laravel curl-скрипты не работают, поэтому проверка выполняется через автотест.
(отличается от ТЗ).


## Как работает защита

1. При взятии заявки строка блокируется для других транзакций
2. Первый запрос успешно меняет статус на `in_progress`
3. Второй запрос не находит заявку со статусом `assigned` и получает ошибку 409

## Проверка через автотест

```bash
docker exec -it repair_app php artisan test --filter RaceConditionTest
```
## Автотесты

В проекте реализованы автотесты для проверки ключевой функциональности.

### Запуск всех тестов
OS Linux
```bash
docker exec -it repair_app php artisan test
```
OS Windows
```bash
 winpty docker exec -it repair_app php artisan test
 ```
