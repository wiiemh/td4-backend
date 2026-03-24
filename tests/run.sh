#!/bin/bash

# Tests unitaires
docker compose run --rm php php bin/phpunit

# Code style check
docker compose run --rm php php vendor/bin/phpcs --standard=PSR12 src

# Static analysis
docker compose run --rm php php vendor/bin/phpstan analyse src
