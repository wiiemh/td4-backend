#!/bin/bash

echo "🚀 Exécution des tests..."
docker compose run --rm php php bin/phpunit
echo "✅ Tests terminés!"
