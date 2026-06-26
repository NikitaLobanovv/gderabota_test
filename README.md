## Старт

```bash
make up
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

## Поиск мест

Веб-приложение на Laravel. Доступно по адресу [http://localhost:8080](http://localhost:8080).

- Форма ввода адреса (только Москва)
- Возвращает: район, улицу, дом, почтовый индекс, ближайшие станции метро
- Уникальные запросы сохраняются в БД, история отображается на странице
- Данные берутся из [DaData Suggestions API](https://dadata.ru/api/suggest/address/)

Для работы укажите токен DaData в `src/.env`:

```ini
DADATA_TOKEN=ваш_токен
DADATA_SECRET=ваш_секрет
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