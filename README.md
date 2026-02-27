# Symfony Docker Project

A Dockerized Symfony 7.2 project with PHP 8.3, Nginx, and PostgreSQL.

## Requirements

- Docker
- Docker Compose

## Stack

- **PHP**: 8.3-fpm
- **Symfony**: 7.2 (latest stable)
- **Nginx**: Alpine
- **PostgreSQL**: 16
- **Composer**: Latest

## Quick Start

### 1. Initial Setup

```bash
# Build and start containers
make build
make up

# Install Symfony project
make install
```

### 2. Access the Application

Open your browser and go to: **http://localhost:8080**

## Available Commands

Run `make help` to see all available commands:

```bash
make build          # Build Docker containers
make up             # Start Docker containers
make down           # Stop Docker containers
make restart        # Restart Docker containers
make logs           # Show Docker logs
make install        # Install Symfony project (first time setup)
make shell          # Access Nginx container shell
make php-shell      # Access PHP container shell
make composer       # Run composer command (use: make composer CMD="require package")
make test           # Run tests
make clear-cache    # Clear Symfony cache
```

## Manual Setup (Alternative)

If you prefer to set up manually without Make:

```bash
# Build containers
docker-compose build

# Start containers
docker-compose up -d

# Install Symfony
docker-compose exec php composer create-project symfony/skeleton:"7.2.*" temp
docker-compose exec php sh -c "mv temp/* temp/.* . 2>/dev/null || true"
docker-compose exec php rm -rf temp
docker-compose exec php composer require webapp
docker-compose exec php composer require --dev symfony/maker-bundle
```

## Database Connection

The database is automatically configured with these credentials:

- **Host**: db (internal) or localhost:5432 (external)
- **Database**: symfony
- **User**: symfony
- **Password**: symfony

Connection string is already configured in `.env`:
```
DATABASE_URL="postgresql://symfony:symfony@db:5432/symfony?serverVersion=16&charset=utf8"
```

## Development

### Running Symfony Console Commands

```bash
docker-compose exec php bin/console <command>
```

### Installing Packages

```bash
make composer CMD="require vendor/package"
# or
docker-compose exec php composer require vendor/package
```

### Creating Controllers, Entities, etc.

```bash
docker-compose exec php bin/console make:controller
docker-compose exec php bin/console make:entity
```

## Project Structure

```
.
├── docker/
│   ├── nginx/
│   │   └── default.conf
│   └── php/
│       └── php.ini
├── Dockerfile
├── docker-compose.yml
├── Makefile
└── README.md
```

## Troubleshooting

### Ports Already in Use

If port 8080 or 5432 is already in use, edit `docker-compose.yml` and change the port mappings:

```yaml
ports:
  - "8081:80"  # Change 8080 to 8081
```

### Permission Issues

If you encounter permission issues:

```bash
docker-compose exec php chown -R www-data:www-data /var/www/html
```

### Clear Cache

```bash
make clear-cache
```

## License

This is a starter template for educational purposes.

