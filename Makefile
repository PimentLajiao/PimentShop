.PHONY: up down inphp

up:
	docker compose up -d

down:
	docker compose down

inphp:
	docker compose exec php sh
