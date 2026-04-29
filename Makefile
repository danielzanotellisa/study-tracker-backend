.PHONY: up down build shell test test-coverage migrate migrate-fresh seed logs \
        install key jwt-secret cache-clear ps

DC  = docker compose
APP = $(DC) exec app

## ── Stack control ────────────────────────────────────────────────────────────

up:
	$(DC) up -d

down:
	$(DC) down

build:
	$(DC) build --no-cache

ps:
	$(DC) ps

## ── Application shell ────────────────────────────────────────────────────────

shell:
	$(APP) bash

## ── Composer ─────────────────────────────────────────────────────────────────

install:
	$(APP) composer install

require:
	$(APP) composer require $(filter-out $@, $(MAKECMDGOALS))

## ── Testing ──────────────────────────────────────────────────────────────────

test:
	$(APP) php artisan test

test-coverage:
	$(APP) php artisan test --coverage

## ── Database ─────────────────────────────────────────────────────────────────

migrate:
	$(APP) php artisan migrate

migrate-fresh:
	$(APP) php artisan migrate:fresh --seed

seed:
	$(APP) php artisan db:seed

## ── Artisan shortcuts ────────────────────────────────────────────────────────

key:
	$(APP) php artisan key:generate

jwt-secret:
	$(APP) php artisan jwt:secret

cache-clear:
	$(APP) php artisan optimize:clear

## ── Logs ─────────────────────────────────────────────────────────────────────

logs:
	$(DC) logs -f app nginx

# Catch-all to allow: make require tymon/jwt-auth
%:
	@:
