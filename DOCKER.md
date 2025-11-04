# Docker Setup for Product Importer

This project uses Docker Compose to run the Symfony application with MySQL database.

## Prerequisites

- Docker
- Docker Compose

## Quick Start

1. **Build and start containers:**
   ```bash
   docker-compose up -d --build
   ```

2. **Run database migrations:**
   ```bash
   docker-compose exec php php bin/console doctrine:migrations:migrate
   ```

3. **Run the import command (test mode):**
   ```bash
   docker-compose exec php php bin/console app:import-products /var/www/html/stock.csv --test
   ```

4. **Run the import command (production mode):**
   ```bash
   docker-compose exec php php bin/console app:import-products /var/www/html/stock.csv
   ```

## Services

- **php**: PHP 8.2 CLI container with Symfony and required extensions
- **database**: MySQL 8.0 database server

## Environment Variables

Create a `.env` file or use `docker-compose.override.yml` to customize:

- `MYSQL_ROOT_PASSWORD`: MySQL root password (default: root)
- `MYSQL_DATABASE`: Database name (default: importTest)
- `MYSQL_USER`: MySQL user (default: app)
- `MYSQL_PASSWORD`: MySQL password (default: app)
- `DATABASE_URL`: Symfony database connection string

## Useful Commands

**Access PHP container shell:**
```bash
docker-compose exec php sh
```

**Access MySQL:**
```bash
docker-compose exec database mysql -u app -papp importTest
```

**View logs:**
```bash
docker-compose logs -f php
docker-compose logs -f database
```

**Stop containers:**
```bash
docker-compose down
```

**Stop and remove volumes (WARNING: deletes data):**
```bash
docker-compose down -v
```

## Copying CSV files to container

If you need to copy a CSV file into the container:

```bash
docker cp /path/to/stock.csv product_importer_php:/var/www/html/stock.csv
```

Or mount a volume in `docker-compose.override.yml`:

```yaml
services:
  php:
    volumes:
      - ./data:/var/www/html/data:ro
```

Then use:
```bash
docker-compose exec php php bin/console app:import-products /var/www/html/data/stock.csv --test
```


