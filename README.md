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

Файл [`task1.sql`](./task1.sql) содержит запрос к таблице `shop`: для каждого артикула выводит поставщика(ов) с максимальной ценой.

Структура таблицы и тестовые данные создаются через Laravel:

```bash
make migrate   # создаёт таблицу shop
make seed      # заполняет тестовыми данными
```

После этого запрос можно выполнить в любом MySQL-клиенте или через контейнер:

```bash
docker compose exec db mysql -u laravel_user -plaravel_password laravel_db < task1.sql
```