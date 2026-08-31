.PHONY: up down inphp init console messenger

up:
	docker compose up -d

down:
	docker compose down

inphp:
	docker compose exec php sh

# Initialize the project from scratch: containers, PHP deps, DB schema,
# fixtures, front assets.
init:
	docker compose up -d
	docker compose exec php composer install
	docker compose exec php php bin/console doctrine:migrations:migrate --no-interaction
	docker compose exec php php bin/console doctrine:fixtures:load --no-interaction
	docker compose exec php php bin/console messenger:setup-transports --no-interaction
	npm install
	npm run build

# Run a bin/console command, e.g.: make console cmd="app:products:export-csv"
console:
	docker compose exec php php bin/console $(cmd)

# Run the Messenger worker (long-running, Ctrl+C to stop).
messenger:
	docker compose exec php php bin/console messenger:consume async
