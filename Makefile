.PHONY: up down build logs shell migrate fresh ps

up:
	docker compose up -d --build

down:
	docker compose down

build:
	docker compose build --no-cache app

migrate:
	docker compose exec app php artisan migrate

seed:
	docker compose exec app php artisan db:seed --force