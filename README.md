## Старт

```bash
cp .env.example ./src/.env
make up
make migrate
make seed
```

## Команды

```bash
make migrate   # применить миграции
make seed      # заполнить БД тестовыми данными
make down      # остановить контейнеры
make build     # пересобрать образ
```

---

## SQL-запрос (task1.sql)

Файл [`task1.sql`](./task1.sql) содержит запрос к таблице `shop`: для каждого артикула выводит поставщика с максимальной ценой.

Структура таблицы и тестовые данные:

```bash
make migrate
make seed
```

После этого запрос можно выполнить:

```bash
docker compose exec db mysql -u laravel_user -plaravel_password laravel_db < task1.sql
```