.PHONY: help docker-up docker-down docker-build docker-install docker-migrate docker-seed docker-shell docker-test docker-logs

help:
	@echo "Docker workflow (see README \"Docker (development)\"):"
	@echo "  make docker-up        - Build images and start stack (detached)"
	@echo "  make docker-down      - Stop and remove containers"
	@echo "  make docker-build     - Rebuild app image"
	@echo "  make docker-install   - composer install in app container"
	@echo "  make docker-migrate   - php artisan migrate in app container"
	@echo "  make docker-seed      - php artisan db:seed"
	@echo "  make docker-shell     - Shell in app container"
	@echo "  make docker-test      - php artisan test in app container"
	@echo "  make docker-logs      - Follow compose logs"

docker-up:
	docker compose up -d

docker-down:
	docker compose down

docker-build:
	docker compose build --no-cache app

docker-install:
	docker compose exec app composer install

docker-migrate:
	docker compose exec app php artisan migrate

docker-seed:
	docker compose exec app php artisan db:seed

docker-shell:
	docker compose exec app sh

docker-test:
	docker compose exec app php artisan test

docker-logs:
	docker compose logs -f