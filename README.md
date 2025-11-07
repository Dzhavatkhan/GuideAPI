# 1. Клонируйте проект
git clone <repository>
cd organization-directory

# 2. Настройте окружение
cp .env.example .env
# Отредактируйте .env файл (настройте базу данных)

# 3. Запустите Docker
docker-compose up -d --build

# 4. Установите зависимости
docker-compose exec app composer install

# 5. Сгенерируйте ключ приложения
docker-compose exec app php artisan key:generate

# 6. Запустите миграции и сиды
docker-compose exec app php artisan migrate --seed

# 7. Сгенерируйте документацию Swagger
docker-compose exec app php artisan l5-swagger:generate

# 8. Доступные адреса:
- Приложение: http://localhost:8000
- Документация API: http://localhost:8000/api/documentation
- PHPMyAdmin (если есть): http://localhost:8080
- База данных: localhost:3306