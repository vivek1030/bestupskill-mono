# 🐳 Dockerized Laravel Setup Guide

Follow these steps to initialize the environment and get the application running using Docker Compose.

## 📋 Prerequisites

* Ensure **Docker** and **Docker Compose** are installed.
* Ensure you have a local copy of the project.

---

## 🚀 Installation Steps

### 1. Spin Up Containers

Start the Docker environment in detached mode.

```bash
docker compose up -d

```

### 2. Environment Configuration

Create your environment file and configure the database.

```bash
cp .env.example .env

```

> [!IMPORTANT]
> **Edit `.env`:** Update the following variables to connect to the PostgreSQL service:
> ```env
> DB_CONNECTION=pgsql
> DB_HOST=postgres
> DB_PORT=5432
> DB_DATABASE=dbname
> DB_USERNAME=username
> DB_PASSWORD=password
> 
> ```
> 
> 

### 3. Install Dependencies & Build

Install the backend and frontend packages.

```bash
# Install PHP dependencies
docker exec -it laravel_app composer install

# Install and compile frontend assets
docker exec -it laravel_app npm install
docker exec -it laravel_app npm run build

```

### 4. Restart Environment

Restart the containers to ensure all environment changes and volumes are correctly mapped.

```bash
docker compose down
docker compose up -d

```

### 5. Application Initialization

Generate the secure application key and migrate the database.

```bash
# Generate unique app key
docker exec -it laravel_app php artisan key:generate

# Run database migrations
docker exec -it laravel_app php artisan migrate

```

### 6. Set Permissions

Apply the necessary permissions for the web server to access the storage and cache.

```bash
docker exec -it laravel_app chown -R www-data:www-data storage bootstrap/cache
docker exec -it laravel_app chmod -R 775 storage bootstrap/cache

```

# PostgreSQL Backup & Restore (Docker)

This project uses PostgreSQL running inside a Docker container.

## Database Details

*   **Container name:** `postgres`
*   **Database name:** `tutor`
*   **Username:** `bestupskill`

- - -

## 📦 Backup Database

Create a backup in **custom format** (`.backup`):

```
docker exec -t postgres pg_dump -U bestupskill -F c tutor > tutor.backup
```

- - -

## ♻️ Restore Database

Restore the database from the backup file:

```
docker exec -i postgres pg_restore -U bestupskill -d tutor < tutor.backup
```

- - -

---

## 🛠 Useful Commands

| Action | Command |
| --- | --- |
| **Stop Services** | `docker compose down` |
| **Start Services** | `docker compose up -d` |
| **Check Logs** | `docker compose logs -f` |
| **Shell Access** | `docker exec -it laravel_app bash` |

---