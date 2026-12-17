# Вводный проект

Система просмотра списка заказов

## Конфигурация и развертывание

Проект использует .env для настройки окружения; если в системе установлены конфликтующие .env (например, устанавливаются в контейнер из кубера) – они считаются более приоритетными, чем записи из .env

После развертывания по инструкции ниже тестовый стенд будет доступен по ссылке http://localhost:8000/orders

### Окружение

Копируем демонстрационный конфигурационный файл и меняем в нем настройки на актуальные

```bash
cp .env.example .env
```

### Докер

Поднять окружение:
```bash
docker-compose up -d
```

Погасить контейнеры:
```bash
docker-compose down
```

### Миграции

Накатить миграции:
```bash
docker compose exec php ./yii migrate --interactive=0
```

Влить [данные](https://drive.google.com/file/d/1hC4ckALINe0rgfDyYpoZiZRZ30EpEwLn/view) в базу:
```bash
docker compose exec -T db sh -c 'mysql -uroot -p"$MYSQL_ROOT_PASSWORD" "$MYSQL_DATABASE"' < test_db_data.sql
```
где test_data.sql – путь к файлу с данными


