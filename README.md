# Вводный проект

Система просмотра и выгрузки списка заказов

Что сделано:
- модульная архитектура в Yii2
- отдельный сервис работы со списком заказов
- инфраструктурный слой для абстракции компонентов от бизнес-логики
- система фильтрации и паджинации
- потоковая выгрузка для экономии памяти
- оптимизация запросов, где это было уместно

## Конфигурация и развертывание

Проект использует .env для настройки окружения; если в системе установлены конфликтующие .env (например, устанавливаются в контейнер из кубера) – они считаются более приоритетными, чем записи из .env

После развертывания по инструкции ниже тестовый стенд будет доступен по адресу `http://localhost:${APP_PORT}/orders` (по умолчанию `APP_PORT=8000`, то есть http://localhost:8000/orders).

### Окружение

Копируем демонстрационный конфигурационный файл, генерируем ключ валидации cookie одной командой и меняем остальные настройки на актуальные:

```bash
cp .env.example .env && COOKIE_KEY=$(openssl rand -hex 32) && sed -i.bak "s/^COOKIE_VALIDATION_KEY=.*/COOKIE_VALIDATION_KEY=${COOKIE_KEY}/" .env && rm -f .env.bak
```

### Докер

Поднять окружение:
```bash
docker compose up -d --build
```

Погасить контейнеры:
```bash
docker compose down
```

### Composer

Зависимости не хранятся в репозитории, поэтому их нужно установить. Composer уже есть в PHP-образе, выполнить установку можно через контейнер:

```bash
docker compose run --rm --workdir /app/application php composer install --no-interaction --prefer-dist
```

Если Composer установлен локально, можно выполнить установку без Docker:

```bash
cd application && composer install --no-interaction --prefer-dist
```

### Миграции

Структура БД создаётся миграциями (дамп с данными в репозиторий не входит).

Сначала накатываем базовые миграции, исключая внешние ключи и дополнительные индексы: внешние ключи требуют загруженных данных (дамп вставляет записи не в порядке, удовлетворяющем FK), а композитные индексы быстрее создать после заливки данных:
```bash
docker compose exec php ./application/yii migrate --interactive=0 --exclude='*add_orders_*'
```

Чтобы наполнить базу тестовыми данными, влить [данные](https://drive.google.com/file/d/1hC4ckALINe0rgfDyYpoZiZRZ30EpEwLn/view):
```bash
docker compose exec -T db sh -c 'mysql -uroot -p"$MYSQL_ROOT_PASSWORD" "$MYSQL_DATABASE"' < test_db_data.sql
```
где `test_db_data.sql` – путь к файлу с данными

После заливки данных накатить оставшиеся миграции (внешние ключи и композитные индексы):
```bash
docker compose exec php ./application/yii migrate --interactive=0
```

### Проверка

После развертывания список заказов доступен по адресу:

```
http://localhost:${APP_PORT:-8000}/orders
```

Язык интерфейса задаётся переменной `APP_LANGUAGE` в `.env` (`en` или `ru`).


