.PHONY: help build up down restart logs install shell php-shell composer test

help: ## Display this help message
	@echo "Available commands:"
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | sort | awk 'BEGIN {FS = ":.*?## "}; {printf "\033[36m%-20s\033[0m %s\n", $$1, $$2}'

build: ## Build Docker containers
	docker compose build

up: ## Start Docker containers
	docker compose up -d

down: ## Stop Docker containers
	docker compose down

restart: down up ## Restart Docker containers

logs: ## Show Docker logs
	docker compose logs -f

install: ## Install Symfony project (first time setup)
	docker compose up -d
	docker compose exec php composer create-project symfony/skeleton:"7.2.*" temp
	docker compose exec php sh -c "mv temp/* temp/.* . 2>/dev/null || true"
	docker compose exec php rm -rf temp
	docker compose exec php composer require webapp
	docker compose exec php composer require --dev symfony/maker-bundle
	@echo "\n✅ Symfony project installed! Access it at http://localhost:8080"

shell: ## Access Nginx container shell
	docker compose exec nginx sh

php-shell: ## Access PHP container shell
	docker compose exec php bash

composer: ## Run composer command (use: make composer CMD="require package")
	docker compose exec php composer $(CMD)

test: ## Run tests
	docker compose exec php bin/phpunit

clear-cache: ## Clear Symfony cache
	docker compose exec php bin/console cache:clear


