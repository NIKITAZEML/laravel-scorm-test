# Laravel SCORM Test

Тестовое Laravel-приложение для загрузки и просмотра SCORM-курсов с сохранением прогресса пользователя. Поддерживаются SCORM 1.2 и SCORM 2004 через пакет [`devianl2/laravel-scorm`](https://github.com/devianl2/laravel-scorm).

## Возможности

- авторизация пользователей;
- загрузка SCORM ZIP-архивов администратором;
- запуск курса во встроенном плеере;
- сохранение `suspend_data`, статуса, позиции и других данных трекинга;
- SQLite для локального запуска и Docker-образ для развертывания.

## Требования

- PHP 8.2+ с расширениями SQLite и ZIP;
- Composer;
- Node.js и npm;
- Docker — только для запуска контейнера.

## Локальный запуск

```bash
git clone <url-репозитория>
cd laravel-scorm-test
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

В Windows PowerShell вместо `cp` используйте:

```powershell
Copy-Item .env.example .env
```

После запуска приложение доступно по адресу <http://127.0.0.1:8000/login>. Для разработки фронтенда можно заменить `npm run build` на `npm run dev`.

### Демо-пользователи

Команда `php artisan migrate --seed` создает пользователей:

| Логин | Пароль | Права |
| --- | --- | --- |
| `admin` | `1234` | просмотр и загрузка курсов |
| `user` | `1234` | просмотр курсов |

Загрузка доступна только пользователю с логином `admin`. Перед использованием в общем окружении замените демонстрационные пароли и настройте авторизацию.

## Запуск через Docker

Создайте `.env`, затем выполните:

```bash
docker compose build
docker compose up -d
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
```

Приложение будет доступно по адресу <http://localhost:8000>. Каталоги `database` и `storage` подключаются к контейнеру как volumes, поэтому база и загруженные курсы сохраняются между перезапусками.

## Основные маршруты

- `GET /login` — форма входа;
- `GET /lesson` — просмотр последнего загруженного курса;
- `POST /scorm/upload` — загрузка курса (только администратор);
- `GET /scorm/{uuid}/launch` — инициализация трекинга;
- `POST /scorm/{uuid}/progress` — сохранение прогресса.

## Тесты

```bash
php artisan test
```

Лицензия проекта — MIT.
