# Books CRUD (Laravel + Docker)

Laravel Test Crud Book.
Приложение находится в папке **`src/`**.
Если установка не через докер то пункты 1, 3, 4, 11 нужно пропустить.
---

## 🚀 Установка

1. Установите Docker и Docker Compose.

2. Склонируйте репозиторий:

   ```bash
   git clone https://github.com/RomanSitdikov/books_crud.git && cd books_crud
   ```

3. Запустите контейнеры:

   ```bash
   sudo docker compose up -d --build
   ```

4. Перейдите внутрь контейнера Laravel:

   ```bash
   sudo docker compose exec laravel-app bash
   ```
   
⚠️ Примечание: все следующие команды необходимо выполнять внутри контейнера
   

5. Скопируйте файл конфигурации:

    ```bash
    cp .env.example .env
    ```

6. Установите зависимости:

    ```bash
    composer install
    ```
7. Создайте символическую ссылку для публичных файлов storage:

    ```bash
    php artisan storage:link
   ```
   
8. Сгенерируйте ключ:

    ```bash
    php artisan key:generate
    ```

9. Выполните миграции и сидеры:
    
    ```bash
    php artisan migrate --seed
    ```
⚠️ Сидеры выполняются долго, так как загружаются тестовые картинки.

10. Дайте права:

    ```bash
    chmod -R 775 storage bootstrap/cache
    ```

    ```bash
    chown -R www-data:www-data storage bootstrap/cache
    ```

11. Перейдите в браузере:

    * Приложение: [http://localhost:8080](http://localhost:8080)
    * phpMyAdmin: [http://localhost:8081](http://localhost:8081)

